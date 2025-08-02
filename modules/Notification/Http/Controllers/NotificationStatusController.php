<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\Notification\Http\RequestQueries\NotificationStatusRequestQuery;
use Modules\Notification\Http\Requests\NotificationStatusStoreRequest;
use Modules\Notification\Http\Resources\NotificationStatusResource;
use Modules\Notification\Models\Notification;
use Modules\Notification\Models\NotificationStatus;
use Modules\Notification\Repositories\NotificationStatusRepository;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class NotificationStatusController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private NotificationStatusRepository $statuses
    ) {}

    /**
     * Store a notification status.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/notifications/{id}/statuses', tags: ['Notification status'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Parameters\Query\Boolean('is_read', true)]
    #[OpenApi\Responses\Created('NotificationStatus')]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function store(NotificationStatusStoreRequest $request, Notification $notification): NotificationStatusResource
    {
        $this->authorize('create', [NotificationStatus::class, $notification]);
        $query = NotificationStatusRequestQuery::make($request, $notification->id);
        $status = $this->statuses->saveOne($query);

        return new NotificationStatusResource($status, 201);
    }
}
