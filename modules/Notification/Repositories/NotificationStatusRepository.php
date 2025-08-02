<?php

declare(strict_types=1);

namespace Modules\Notification\Repositories;

use Modules\Notification\Http\RequestQueries\NotificationStatusRequestQuery;
use Modules\Notification\Models\Notification;
use Modules\Notification\Models\NotificationStatus;

class NotificationStatusRepository
{
    /**
     * Notification key.
     */
    private string $notificationKey = 'notification_id';

    /**
     * User key.
     */
    private string $userKey = 'user_id';

    /**
     * Read key.
     */
    private string $readKey = 'read_at';

    /**
     * Save all statuses.
     */
    public function saveMany(NotificationStatusRequestQuery $query)
    {
        // get auth user
        $user_id = auth()->id();

        // read private notifications
        $privateNotificationBuilder = NotificationStatus::query()
            ->user($user_id)
            ->whereNull('read_at');

        $privateNotificationBuilder->update([
            $this->readKey => now(),
        ]);
        //

        // reading public notifications
        // all public notifications
        $publicNotificationsBuilder = Notification::query()
            ->whereNull('event');

        // is read list
        $publicReadNotificationsBuilder = Notification::query()
            ->leftJoin('notification_statuses', 'notifications.id', '=', 'notification_statuses.notification_id')
            ->where('notification_statuses.user_id', '=', $user_id)
            ->whereNull('event');

        $unreadPublicNotifications = $publicNotificationsBuilder->pluck('id')
            ->diff($publicReadNotificationsBuilder->pluck('notifications.id'))
            ->values();

        $values = array_map(fn (int $notificationId): array => [
            $this->notificationKey => $notificationId,
            $this->userKey => $user_id,
            $this->readKey => now(),
        ], $unreadPublicNotifications->toArray());

        NotificationStatus::query()
            ->insert($values);
    }

    /**
     * Sava a status.
     */
    public function saveOne(NotificationStatusRequestQuery $query): NotificationStatus
    {
        /** @var Notification $notification */
        $notification = Notification::query()->findOrFail($query->notificationId);

        /** @var NotificationStatus $status */
        $status = $notification->status()->updateOrCreate(
            [
                $this->userKey => $query->userId,
            ],
            [
                $this->userKey => $query->userId,
                $this->readKey => $query->isRead ? now() : null,
            ]
        );

        return $status;
    }
}
