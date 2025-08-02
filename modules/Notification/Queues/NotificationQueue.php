<?php

declare(strict_types=1);

namespace Modules\Notification\Queues;

use App\Support\Websockets\WebsocketsQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Queue;
use Modules\Notification\Models\Notification;
use Modules\Notification\Models\NotificationStatus;
use Modules\Subscribe\Services\SubscribeService;

class NotificationQueue
{
    public function __construct(
        private readonly SubscribeService $service
    ) {}

    public function fire($job, array $data)
    {
        $statuses = $this->getNotificationStatuses($this->getUserId($data), $data['listeners']);

        if ($statuses->count()) {
            $notification = $this->createNotification($data, $statuses);

            // !!! refactoring later (create event)
            Queue::push(WebsocketsQueue::class, [
                'id' => $notification->id,
                'entity' => Notification::class,
                'event' => $notification->event,
            ]);
        }

        $job->delete();
    }

    private function getUserId(array $data)
    {
        if (empty($data['user'])) {
            return null;
        }

        return $data['user']['id'];
    }

    private function getAvatar(array $data)
    {
        if (empty($data['user'])) {
            // system icon
            return config('filesystems.disks.do.url').'/images/avatar.jpg';
        }

        return $data['user']['avatar'];
    }

    private function getAccount(array $data)
    {
        if (empty($data['user'])) {
            return null;
        }

        return $data['user']['account'];
    }

    private function getName(array $data)
    {
        if (empty($data['user'])) {
            return null;
        }

        return $data['user']['name'];
    }

    private function createNotification(array $data, Collection $statuses): Notification
    {
        // notification create
        $notification = new Notification([
            'type' => $data['type'] ?? 'subscribe',
            'user_id' => $this->getUserId($data),
            'event' => $data['event'],
            'payload' => [
                'avatar' => $this->getAvatar($data),
            ],
        ]);

        $notification->save();

        $notification->statuses()->saveMany($statuses);

        $notification->title()->createMany([
            [
                'language' => 'ru',
                'field' => 'title',
                'text' => sprintf($data['title']['ru'], $this->getName($data)),
            ],
            [
                'language' => 'en',
                'field' => 'title',
                'text' => sprintf($data['title']['en'], $this->getName($data)),
            ],
        ]);

        $notification->content()->createMany([
            [
                'language' => 'ru',
                'field' => 'content',
                'text' => sprintf($data['content']['ru'], $this->getName($data)),
            ],
            [
                'language' => 'en',
                'field' => 'content',
                'text' => sprintf($data['content']['en'], $this->getName($data)),
            ],
        ]);

        return $notification;
    }

    private function getNotificationStatuses($emit_id, $data): Collection
    {
        $userIds = [];

        if (is_array($data)) {

            $userIds = $data;

        } elseif (! is_array($data) && $data === 'followers') {

            $userIds = $this->service->followersList($emit_id)
                ->pluck('id')
                ->toArray();

        } elseif (! is_array($data) && $data === 'following') {

            $userIds = $this->service->followingList($emit_id)
                ->pluck('id')
                ->toArray();

        }

        return collect($userIds)->map(fn ($user_id) => new NotificationStatus([
            'user_id' => $user_id,
        ]));
    }
}
