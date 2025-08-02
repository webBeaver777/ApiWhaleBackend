<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\Notification\Http\RequestQueries\NotificationStatusRequestQuery;
use Modules\Notification\Http\Requests\NotificationStatusBulkStoreRequest;
use Modules\Notification\Models\NotificationStatus;
use Modules\Notification\Repositories\NotificationRepository;
use Modules\Notification\Repositories\NotificationStatusRepository;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class NotificationStatusBulkController extends BaseController
{
    /**
     * Notification repository.
     */
    private NotificationRepository $notifications;

    /**
     * Notification status repository.
     */
    private NotificationStatusRepository $statuses;

    /**
     * Constructor.
     */
    public function __construct(NotificationRepository $notifications, NotificationStatusRepository $statuses)
    {
        $this->notifications = $notifications;
        $this->statuses = $statuses;
    }

    /**
     * Store a listing of the notification statuses.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/notifications/statuses', tags: ['Notification status'])]
    #[OpenApi\Responses\Created('NotificationStatusCollection')]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\Unprocessable]
    #[OpenApi\Responses\ServerError]
    public function store(NotificationStatusBulkStoreRequest $request)
    {
        $query = NotificationStatusRequestQuery::make($request);
        // $notifications = $this->notifications->getByIds($query->notificationIds);
        // $this->authorize('createMany', [NotificationStatus::class, $notifications]);
        $this->statuses->saveMany($query);

        return [
            'data' => 'All notifications read successfully!',
        ];
    }
}
