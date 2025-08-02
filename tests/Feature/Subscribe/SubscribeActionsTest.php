<?php

namespace Tests\Feature\Subscribe;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class SubscribeActionsTest extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->user1 = 401;
        $this->user2 = 402;
        $this->user3 = 403;
        $this->user4 = 404;
        $this->user5 = 405;
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->client->collection('users')->delete();
    }

    public function test_follow()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/user/follow', [
                'user_id' => $this->user2,
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);
        $user_actions_2 = $this->getUserActions($this->user2);

        $this->assertEquals(1, $user_actions_1['subscribes']['active_follows']);
        $this->assertEquals(1, $user_actions_2['subscribes']['passive_follows']);
    }

    public function test_follow_2_users()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/user/follow', [
                'user_id' => $this->user2,
            ])
            ->assertStatus(200);

        $this->authUserId($this->user1)
            ->post('/api/v1/user/follow', [
                'user_id' => $this->user3,
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);
        $user_actions_2 = $this->getUserActions($this->user2);
        $user_actions_3 = $this->getUserActions($this->user3);

        $this->assertEquals(2, $user_actions_1['subscribes']['active_follows']);
        $this->assertEquals(1, $user_actions_2['subscribes']['passive_follows']);
        $this->assertEquals(1, $user_actions_3['subscribes']['passive_follows']);
    }

    public function test_follow_unfollow()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/user/follow', [
                'user_id' => $this->user2,
            ])
            ->assertStatus(200);

        $this->authUserId($this->user1)
            ->post('/api/v1/user/unfollow', [
                'user_id' => $this->user2,
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);
        $user_actions_2 = $this->getUserActions($this->user2);

        $this->assertEquals(0, $user_actions_1['subscribes']['active_follows']);
        $this->assertEquals(0, $user_actions_2['subscribes']['passive_follows']);
    }
}
