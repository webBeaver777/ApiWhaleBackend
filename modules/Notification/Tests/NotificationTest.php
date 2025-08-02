<?php

namespace Modules\Notification\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Notification\Database\Seeders\DatabaseSeeder;
use Modules\Notification\Events\CustomEvent;
use Modules\Notification\Models\Notification;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_response_for_route_notification_is_notification_index(): void
    {
        $this
            ->authUserId(100)
            ->get('api/v1/notifications')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'title' => [],
                        'content' => [],
                        'type',
                        'status' => [
                            'id',
                            'notification_id',
                            'user_id',
                            'is_read',
                            'read_at',
                        ],
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);
    }

    public function test_that_will_read_all_notifications()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/notifications/statuses')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data',
            ]);
    }

    public function test_that_will_read_one_notification_unauth_401()
    {
        $notification = Notification::all()->random();

        $this->post(sprintf('/api/v1/notifications/%s/statuses', $notification->id))
            ->assertStatus(401);
    }

    public function test_that_will_read_one_notification_not_my_200()
    {
        $notification = Notification::all()->random();

        $this->authUserId(400)
            ->post(sprintf('/api/v1/notifications/%s/statuses', $notification->id))
            ->assertStatus(422);
    }

    public function test_that_will_read_one_public_200()
    {
        $notification = Notification::all()->random();

        $myStatus = $notification->statuses()->whereUserId(400)->first();

        $this->assertNull($myStatus);

        $this->authUserId(400)
            ->post(sprintf('/api/v1/notifications/%s/statuses', $notification->id), [
                'user_id' => 400,
                'is_read' => true,
            ])
            ->assertStatus(201);

        $myStatus = $notification->statuses()->whereUserId(400)->first();

        $this->assertInstanceOf(\Carbon\Carbon::class, $myStatus->read_at);
    }

    public function test_that_will_read_one_private_200()
    {
        $this->createPrivateNotification();

        $notification = Notification::latest()->first();

        $myStatus = $notification->statuses()->whereUserId(400)->first();

        $this->assertNull(isset($myStatus) ? $myStatus->read_at : $myStatus);

        $this->authUserId(400)
            ->post(sprintf('/api/v1/notifications/%s/statuses', $notification->id), [
                'user_id' => 400,
                'is_read' => true,
            ])
            ->assertStatus(201);

        $myStatus = $notification->statuses()->whereUserId(400)->first();

        $this->assertInstanceOf(\Carbon\Carbon::class, $myStatus->read_at);
    }

    public function test_push_from_out_services_notifications_validation_422()
    {
        $this->post('/api/v1/notifications/push')
            ->assertStatus(422);
    }

    public function test_push_from_out_services_200()
    {
        $this->post('/api/v1/notifications/push', [
            'title' => 'Title from Marketplace',
            'content' => 'Content from Marketplace',
            'listeners' => [
                400,
            ],
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data',
            ]);
    }

    private function createPrivateNotification()
    {
        event(new CustomEvent([
            'title' => 'title',
            'content' => 'content',
            'listeners' => [
                100,
                400,
            ],
        ]));
    }
}
