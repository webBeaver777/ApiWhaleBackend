<?php

namespace Modules\Subscribe\Listeners;

use App\Models\User;
use Exception;
use Modules\Notification\Queues\NotificationQueue;
use Queue;

class NotificationListener
{
    public function handle($event)
    {
        // user object
        $user = $event->payload['emit'] ?? null;

        if (! $user instanceof User) {
            throw new Exception('user failed');
        }

        Queue::push(NotificationQueue::class, [
            'type' => $event->type,
            'event' => $event->alias,
            'title' => $event->title,
            'content' => $event->content,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar' => $user->avatar_path,
                'account' => $user->account,
            ],
            'listeners' => $event->payload['listeners'],
        ]);

        if (app()->environment(['local', 'stage'])) {
            \Illuminate\Support\Facades\Log::channel('events')->info($event->alias.':'.$user->name);
        }
    }
}
