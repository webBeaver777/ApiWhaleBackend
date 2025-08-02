<?php

namespace Modules\Notification\Listeners;

use Illuminate\Support\Facades\Queue;
use Modules\Notification\Queues\NotificationQueue;

class NotificationListener
{
    public function handle($event)
    {
        Queue::push(NotificationQueue::class, [
            'type' => $event->type,
            'event' => $event->payload['event'] ?? $event->alias,
            'title' => $event->title ?: [
                'en' => $event->payload['title'],
                'ru' => $event->payload['title'],
            ],
            'content' => $event->content ?: [
                'en' => $event->payload['content'],
                'ru' => $event->payload['content'],
            ],
            'listeners' => $event->payload['listeners'],
        ]);
    }
}
