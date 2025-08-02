<?php

namespace Modules\NotificationUsers\Tests\NotificationUsersController;

use Modules\NotificationUsers\Tests\NotificationUsersBase;

class SaveListTest extends NotificationUsersBase
{
    public function test_save_unauth(): void
    {
        // dd(collect(config('notification.list'))->pluck('id'));

        $this->post('/api/v1/save_notification')
            ->assertStatus(401);
    }

    public function test_save_with_failed_data(): void
    {
        // dd(collect(config('notification.list'))->pluck('id'));

        $this->authUserId(400)
            ->post('/api/v1/save_notification', [
                'notification_id' => 999,
            ])
            ->assertStatus(422);
    }

    public function test_save_with_accepted_data(): void
    {
        $notifications = collect(config('notification.list'))->pluck('id');

        $this->authUserId(400)
            ->post('/api/v1/save_notification', [
                'notification_id' => $notifications->random(),
                'active' => false,
                'provider' => 'app',
            ])
            ->assertStatus(200);
    }
}
