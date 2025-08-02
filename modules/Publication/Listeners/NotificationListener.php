<?php

namespace Modules\Publication\Listeners;

use App\Models\User;
use Exception;
use Modules\Notification\Queues\NotificationQueue;
use Queue;

class NotificationListener
{
    public function handle($event)
    {
        // user object
        $user = $event->payload['emit'];

        if (! $user instanceof User) {
            throw new Exception('user failed');
        }

        Queue::push(NotificationQueue::class, [
            'type' => $event->type,
            'title' => $event->title,
            'content' => $event->content,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar' => $user->avatar_path,
                'account' => $user->account,
            ],
            'event' => $event->alias,
            'data' => $event->payload['data'],
            'listeners' => $event->payload['listeners'],
        ]);

        if (app()->environment(['local', 'stage'])) {
            \Illuminate\Support\Facades\Log::channel('events')->info($event->alias.':'.$user->name);
        }
    }
}
