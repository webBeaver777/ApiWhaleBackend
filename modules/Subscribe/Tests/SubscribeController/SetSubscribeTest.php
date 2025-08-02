<?php

namespace Modules\Subscribe\Tests\SubscribeController;

use Modules\Subscribe\Tests\SubscribeBase;

class SetSubscribeTest extends SubscribeBase
{
    public function test_will_follow_me_to_user(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->post('/api/v1/user/follow', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }

    public function test_set_follow_me_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/user/follow')
            ->assertStatus(401);
    }

    public function test_set_follow_me_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/follow')
            ->assertStatus(422);
    }

    public function test_will_unfollow_me_from_user(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->post('/api/v1/user/unfollow', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }

    public function test_set_un_follow_me_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/user/unfollow')
            ->assertStatus(401);
    }

    public function test_set_un_follow_me_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/unfollow')
            ->assertStatus(422);
    }

    public function test_will_unlink_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->post('/api/v1/user/unlink', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }

    public function test_set_unlink_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/user/unlink')
            ->assertStatus(401);
    }

    public function test_set_unlink_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/unlink')
            ->assertStatus(422);
    }

    public function test_will_block_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->post('/api/v1/user/block', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }

    public function test_set_block_user_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/user/block')
            ->assertStatus(401);
    }

    public function test_set_block_user_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/block')
            ->assertStatus(422);
    }

    public function test_will_unblock_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->post('/api/v1/user/unblock', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }

    public function test_set_un_block_user_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/user/unblock')
            ->assertStatus(401);
    }

    public function test_set_un_block_user_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/unblock')
            ->assertStatus(422);
    }
}
