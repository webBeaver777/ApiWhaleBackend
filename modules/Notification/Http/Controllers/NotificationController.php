<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Modules\Notification\Events\CustomEvent;
use Modules\Notification\Http\Requests\NotificationIndexRequest;
use Modules\Notification\Http\Requests\PushRequest;
use Modules\Notification\Http\Resources\NotificationResourceCollection;
use Modules\Notification\Repositories\NotificationRepository;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\User\Repositories\UserRepository;
use OpenApi\Attributes as OA;

class NotificationController extends BaseController
{
    public function __construct(
        private NotificationRepository $notifications,
        private UserRepository $users
    ) {}

    #[OA\Get(path: '/api/v1/notifications', tags: ['Notification'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('page', false)]
    #[OpenApi\Responses\Success('NotificationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(NotificationIndexRequest $request): NotificationResourceCollection
    {
        // $query = NotificationRequestQuery::make($request);

        // TODO $this->authorize('viewAny', [Notification::class, $query->userId]);
        $notifications = $this->notifications->getAll($request->get('type'));

        return new NotificationResourceCollection($notifications);
    }

    public function types()
    {
        return response()->json([
            'types' => [
                'general',
                'publications',
                'followings',
                'my_notifications',
                'system',
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/notifications/push",
     *     summary="Notification push",
     *     tags={"Notification"},
     *
     *     @OA\RequestBody(
     *
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *
     *             @OA\Schema(
     *
     *                 @OA\Property(
     *                      property="title",
     *                      type="string",
     *                      description="Message title",
     *                 ),
     *                 @OA\Property(
     *                      property="content",
     *                      type="string",
     *                      description="Message content",
     *                 ),
     *                 @OA\Property(
     *                     property="listeners[]",
     *                     type="array",
     *                     description="List of listeners",
     *
     *                     @OA\Items(type="integer")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 example="done"
     *             ),
     *             @OA\Property(
     *                 property="data",
     *                 type="string",
     *                 example="Notification pushed successfully!"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *          response=422,
     *          description="Unprocessable Content"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error"
     *     )
     * )
     *
     * @throws ValidationException
     */
    public function push(PushRequest $request): JsonResponse
    {
        // check listeners
        $checkedListeners = $this->users->exists($request->listeners)
            ->pluck('id')
            ->toArray();

        if (! $checkedListeners) {
            throw ValidationException::withMessages([
                'message' => 'User list failed!',
            ]);
        }

        event(new CustomEvent([
            'event' => $request->event,
            'title' => $request->title,
            'content' => $request->content,
            'listeners' => $checkedListeners,
        ]));

        return response()->json([
            'status' => 'done',
            'data' => 'Notification pushed successfully!',
        ]);
    }
}
