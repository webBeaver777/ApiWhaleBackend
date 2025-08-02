<?php

namespace App\Support\Websockets;

use Modules\Notification\Models\Notification;
use Modules\User\Models\User;
use Websockets;

class WebsocketsQueue
{
    public function fire($job, $data)
    {
        if (empty($data['entity'])) {
            Websockets::toUsers($data['listeners'])
                ->event($data['event'] ?? 'nullable')
                ->toData($data['data'] ?? [])
                ->send('Notification unfollow');
        }

        if (isset($data['entity']) && $data['entity'] == Notification::class) {

            $entity = $data['entity'];

            $userListIds = [];

            $notification = $entity::find($data['id']);

            if ($notification->statuses()->exists()) {
                $userListIds = $notification->statuses
                    ->pluck('user_id')
                    ->toArray();
            }

            // send
            \App\Facades\Notification::to(User::whereIn('id', $userListIds)->get())
                ->via(['app', 'mail'])
                ->withData($data)
                ->send($data['event']);
        }

        $job->delete();
    }
}
