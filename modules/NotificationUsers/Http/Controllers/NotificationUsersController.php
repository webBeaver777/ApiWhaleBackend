<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\NotificationUsers\DTO\NotificationUserDTO;
use Modules\NotificationUsers\Http\Requests\SaveNotificationListRequest;
use Modules\NotificationUsers\Http\Requests\UnsubscribeMailRequest;
use Modules\NotificationUsers\Services\NotificationUserService;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class NotificationUsersController extends BaseController
{
    public function __construct(
        private readonly NotificationUserService $notificationUserService
    ) {}

    #[OA\Get(path: '/api/v1/notification_list', tags: ['NotificationUser'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Unauthorized]
    public function getList(): JsonResponse
    {
        $jsonArray = $this->notificationUserService->getList(auth()->id());

        return response()->json($jsonArray);
    }

    #[OA\Post(path: '/api/v1/save_notification', tags: ['NotificationUser'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Request object containing content and image file',
        required: false,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'notification_id',
                        type: 'integer'
                    ),
                    new OA\Property(
                        property: 'notification_user_id',
                        type: 'integer'
                    ),
                    new OA\Property(
                        property: 'provider',
                        type: 'text'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Success('NotificationUser')]
    public function saveList(SaveNotificationListRequest $request): string
    {
        $dto = new NotificationUserDTO($request);

        return $this->notificationUserService->upsert($dto)->toJson();
    }

    public function unsubscribe(UnsubscribeMailRequest $request): JsonResponse
    {
        $email = $request->input('email');

        if ($this->notificationUserService->unsubscribe($email)) {
            return response()->json('Unsubscribed');
        }

        return response()->json('Not found');
    }
}
