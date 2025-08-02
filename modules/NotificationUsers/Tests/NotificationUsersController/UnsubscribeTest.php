<?php

namespace Modules\NotificationUsers\Tests\NotificationUsersController;

use Modules\NotificationUsers\Tests\NotificationUsersBase;
use Modules\User\Models\User;

class UnsubscribeTest extends NotificationUsersBase
{
    public function test_unsubscribe_unauth(): void
    {
        $this->post('/api/v1/notification/unsubscribe')
            ->assertStatus(401);
    }

    public function test_unsubscribe_not_valid_email(): void
    {
        $this->authUserId(400)
            ->post('/api/v1/notification/unsubscribe', [
                'email' => 'asdsdsds',
            ])
            ->assertStatus(422);
    }

    public function test_unsubscribe_success(): void
    {
        $user = User::find(400);

        $this->authUserId(400)
            ->post('/api/v1/notification/unsubscribe', [
                'email' => $user->email,
            ])
            ->assertStatus(200);
    }
}
