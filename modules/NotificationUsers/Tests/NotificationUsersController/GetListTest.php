<?php

namespace Modules\NotificationUsers\Tests\NotificationUsersController;

use Illuminate\Testing\Fluent\AssertableJson;
use Modules\NotificationUsers\Models\NotificationUser;
use Modules\NotificationUsers\Tests\NotificationUsersBase;

class GetListTest extends NotificationUsersBase
{
    public function test_list_without_blocked_default(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/notification_list')
            ->assertStatus(200)
            ->assertJson(function (AssertableJson $json) {
                $json->has('0', 2);
                $json->has('0', function (AssertableJson $json) {
                    $json
                        ->where('types.0.items.0.active', true)
                        ->etc();
                });
            })
            ->assertJsonStructure([
                '*' => [
                    'types' => [
                        '*' => [
                            'type',
                            'items' => [
                                '*' => [
                                    'notification_id',
                                    'type',
                                    'title',
                                    'is_work',
                                    'active',
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
    }

    public function test_list_with_blocked(): void
    {
        $notificationUser = new NotificationUser;
        $notificationUser->user_id = 400;
        $notificationUser->blocked = [1];
        $notificationUser->provider = 'app';
        $notificationUser->save();

        $this->authUserId(400)
            ->get('/api/v1/notification_list')
            ->assertStatus(200)
            ->assertJson(function (AssertableJson $json) {
                $json->has('0', 2);
                $json->has('0', function (AssertableJson $json) {
                    $json
                        ->where('types.0.items.0.active', false)
                        ->etc();
                });
            });
    }
}
