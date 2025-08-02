<?php

namespace App\Support\Notifications\Providers;

use App\Facades\Websockets;
use Modules\Notification\Models\Notification;

class AppProvider extends BaseProvider
{
    public function fire($alias, $notification, $user, $data): void
    {
        // set notification visible
        if ($data['entity'] === Notification::class) {
            $notificationModel = Notification::find($data['id']);
            $notificationModel->is_visible = 1;
            $notificationModel->save();
        }

        Websockets::toUsers([$user->id])
            ->event($alias ?? 'nullable')
            ->send('Notification', '', $data);
    }
}
