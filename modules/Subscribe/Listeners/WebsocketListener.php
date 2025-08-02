<?php

namespace Modules\Subscribe\Listeners;

use App\Models\User;
use App\Support\Websockets\WebsocketsQueue;
use Exception;
use Queue;

class WebsocketListener
{
    public function handle($event)
    {
        // user object
        $user = $event->payload['emit'];

        if (! $user instanceof User) {
            throw new Exception('user failed');
        }

        Queue::push(WebsocketsQueue::class, [
            'entity' => null,
            'event' => $event->alias,
            'listeners' => $event->payload['listeners'],
            'data' => $event->payload['data'] ?? [],
        ]);

        if (app()->environment(['local', 'stage'])) {
            \Illuminate\Support\Facades\Log::channel('events')->info($event->alias.':'.$user->name);
        }
    }
}
