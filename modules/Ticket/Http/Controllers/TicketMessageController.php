<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Ticket\Http\RequestQueries\TicketMessageRequestQuery;
use Modules\Ticket\Http\Requests\TicketMessageIndexRequest;
use Modules\Ticket\Http\Requests\TicketMessageMakeReadRequest;
use Modules\Ticket\Http\Requests\TicketMessageSendRequest;
use Modules\Ticket\Http\Resources\TicketMessageResource;
use Modules\Ticket\Http\Resources\TicketMessageResourceCollection;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Repositories\TicketMessageRepository;
use Modules\Ticket\Services\TicketService;
use OpenApi\Attributes as OA;

class TicketMessageController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly TicketMessageRepository $messages,
        private readonly TicketService $service
    ) {}

    /**
     * Return a listing of the ticket messages.
     *
     * @throws AuthorizationException
     */
    #[OA\Get(path: '/api/v1/ticket/{id}/messages', tags: ['Ticket message'])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Parameters\Query\PerPage]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('TicketMessageCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(TicketMessageIndexRequest $request, Ticket $ticket): TicketMessageResourceCollection
    {
        $this->authorize('view', $ticket);
        $query = TicketMessageRequestQuery::make($request, $ticket->id);
        $ticket->makeRead();
        $messages = $this->messages->getAll($query);

        return new TicketMessageResourceCollection($messages);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/ticket/{ticket}/send-message",
     *     summary="Send a message for a ticket",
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
     *         @OA\JsonContent(ref="#/components/schemas/TicketMessageSendRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success response",
     *
     *         @OA\JsonContent(ref="#/components/schemas/TicketMessageResource")
     *     ),
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Ticket not found.")
     *         )
     *     )
     * )
     */
    public function sendMessage(TicketMessageSendRequest $request, Ticket $ticket): TicketMessageResource
    {
        $this->authorize('view', $ticket);
        $message = $this->service->storeMessage($request, $ticket);

        return TicketMessageResource::make($message);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/ticket/make-read",
     *     tags={"Ticket message"},
     *     summary="Mark messages as read",
     *     operationId="markMessagesAsRead",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"name", "ticketID"},
     *
     *             @OA\Property(
     *                 property="name",
     *                 type="string",
     *                 example="John Doe",
     *                 description="The name of the user"
     *             ),
     *             @OA\Property(
     *                 property="ticketID",
     *                 type="integer",
     *                 example=12345,
     *                 description="The ID of the ticket"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="integer",
     *                 description="The status of the operation"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 description="Error status message"
     *             )
     *         )
     *     )
     * )
     */
    public function makeRead(TicketMessageMakeReadRequest $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->only(['ticketID']);
        $ticketID = $data['ticketID'];

        if (! $ticketID) {
            return response()->json([
                'status' => 'Bad Request',
            ]);
        }

        $messages = DB::table('messages')
            ->where('ticket_id', '=', $ticketID)
            ->update(['is_read' => 1]);

        return response()->json([
            'status' => $messages,
        ]);
    }
}
