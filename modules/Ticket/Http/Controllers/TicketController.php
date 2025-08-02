<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Ticket\Helpers\TicketHelper;
use Modules\Ticket\Http\RequestQueries\TicketRequestQuery;
use Modules\Ticket\Http\Requests\CreateTicketRequest;
use Modules\Ticket\Http\Requests\FeedbackRequest;
use Modules\Ticket\Http\Requests\LangRequest;
use Modules\Ticket\Http\Requests\TicketIndexRequest;
use Modules\Ticket\Http\Requests\TicketShowRequest;
use Modules\Ticket\Http\Resources\FaqChResource;
use Modules\Ticket\Http\Resources\FaqEnResource;
use Modules\Ticket\Http\Resources\FaqRuResource;
use Modules\Ticket\Http\Resources\FeedbackResource;
use Modules\Ticket\Http\Resources\MaxTickedReached;
use Modules\Ticket\Http\Resources\TicketListResourceCollection;
use Modules\Ticket\Http\Resources\TicketResource;
use Modules\Ticket\Http\Resources\TicketTopicResource;
use Modules\Ticket\Http\Resources\TopicResource;
use Modules\Ticket\Models\FaqCategory;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketTopic;
use Modules\Ticket\Repositories\TicketRepository;
use Modules\Ticket\Services\TicketService;
use OpenApi\Attributes as OA;

class TicketController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private TicketRepository $tickets,
        private TicketService $service
    ) {}

    /**
     * Return a listing of the tickets.
     *
     * @throws AuthorizationException
     */
    #[OA\Get(path: '/api/v1/tickets', tags: ['Ticket'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Limit]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('TicketListCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(TicketIndexRequest $request)
    {
        $query = TicketRequestQuery::make($request);
        $this->authorize('viewAny', [Ticket::class, $query->userId]);
        [$total, $tickets] = $this->tickets->getAll($query);

        $totalPages = (int) ceil($total / $query->limit);

        return [
            'data' => [
                'page' => $query->page,
                'total' => $totalPages,
                'list' => new TicketListResourceCollection($tickets),
            ],
        ];
    }

    /**
     * Return a ticket.
     *
     * @throws AuthorizationException
     */
    #[OA\Get(path: '/api/v1/tickets/{id}', tags: ['Ticket'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('Ticket')]
    #[OpenApi\Responses\NotFound]
    #[OpenApi\Responses\Unauthorized]
    public function show(TicketShowRequest $request, int $id): TicketResource
    {
        $query = TicketRequestQuery::make($request, $id);
        $ticket = $this->tickets->get($query);
        $this->authorize('view', $ticket);

        return new TicketResource($ticket);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/ticket/{ticket}/close",
     *     summary="Close a ticket",
     *     tags={"Ticket"},
     *     security={{"bearerAuth": {}}},
     *
     *     @OA\Parameter(
     *         name="ticket",
     *         in="path",
     *         description="Ticket ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *
     *         @OA\JsonContent(ref="#/components/schemas/TicketStatusResource")
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Ticket not found"
     *     )
     * )
     */
    public function close(Ticket $ticket): TicketResource
    {
        $ticket->update(['status_id' => '3']);

        return TicketResource::make($ticket);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/ticket/{ticket}/feedback",
     *     summary="Send a feedback for a ticket",
     *     tags={"Ticket"},
     *     security={{"bearerAuth": {}}},
     *
     *     @OA\Parameter(
     *         name="ticket",
     *         in="path",
     *         description="ID of the ticket",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/FeedbackRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success response",
     *
     *         @OA\JsonContent(ref="#/components/schemas/FeedbackResource")
     *     ),
     *     ),
     * )
     */
    public function feedback(FeedbackRequest $request, Ticket $ticket)
    {
        if ($ticket->allow_feedback) {
            $feedback = TicketHelper::sendFeedback($request, $ticket);

            return FeedbackResource::make($feedback);
        }

        return response([
            'status' => 'error',
            'data' => [
                'message' => 'Feedback not allowed',
            ],
        ], 422);
    }

    /**
     * Create a new ticket.
     *
     * @OA\Post(
     *     path="/api/v1/ticket/create",
     *     operationId="createTicket",
     *     tags={"Ticket"},
     *     summary="Create a new ticket",
     *     security={{"bearerAuth": {}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/CreateTicketRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *
     *         @OA\JsonContent(ref="#/components/schemas/TicketResource")
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Max Tickets Reached",
     *
     *         @OA\JsonContent(ref="#/components/schemas/MaxTickedReached")
     *     )
     * )
     */
    public function create(CreateTicketRequest $request): TicketResource|MaxTickedReached
    {
        if (auth()->user()->tickets()->whereIn('status_id', [1, 2])->count() > 2) {
            return MaxTickedReached::make([]);
        }

        $duplicate_id = TicketHelper::checkDuplicate($request, auth()->id());

        $ticket = auth()->user()->tickets()->create($request->merge([
            'status_id' => 1,
            'duplicate_id' => $duplicate_id,
        ])->all());

        $message = $this->service->storeMessage($request, $ticket);
        $ticket->lang = $request->lang ?? 'en';

        return TicketResource::make($ticket);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/ticket/topics",
     *     operationId="getTopics",
     *     tags={"Ticket"},
     *     summary="Get topics",
     *     description="Retrieve a list of topics with translations",
     *     security={{ "bearerAuth":{} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="title", type="string"),
     *                     @OA\Property(
     *                         property="translations",
     *                         type="object",
     *                         @OA\AdditionalProperties(
     *                             type="object",
     *                             @OA\Property(property="title", type="string")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getTopics(): JsonResource
    {
        $topics = TicketTopic::where('is_deleted', false)
            ->with(['translations' => function($query) {
                $query->where('field', 'title');
            }])
            ->get();

        return TicketTopicResource::collection($topics);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/ticket/faq",
     *     operationId="faq",
     *     tags={"Ticket"},
     *     summary="FAQ",
     *     description="Retrieve FAQ categories and questions",
     *
     *     @OA\Parameter(
     *         name="lang",
     *         in="query",
     *         description="Language code",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="array",
     *
     *             @OA\Items(ref="#/components/schemas/FaqResource")
     *         )
     *     )
     * )
     */
    public function faq(LangRequest $request): JsonResource
    {
        $faqCategories = FaqCategory::all();

        switch ($request->lang) {
            case 'en': return FaqEnResource::collection($faqCategories);
            case 'ru': return FaqRuResource::collection($faqCategories);
            case 'cn': return FaqChResource::collection($faqCategories);
        }

        return FaqEnResource::collection($faqCategories);
    }
}
