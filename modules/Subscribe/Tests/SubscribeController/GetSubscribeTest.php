<?php

namespace Modules\Subscribe\Tests\SubscribeController;

use Modules\Subscribe\Tests\SubscribeBase;

class GetSubscribeTest extends SubscribeBase
{
    public function test_will_following_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->get('/api/v1/user/following', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ]);
    }

    public function test_get_following_unauth_is_401(): void
    {
        $this
            ->get('/api/v1/user/following')
            ->assertStatus(401);
    }

    public function test_get_following_empty_is_200(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/user/following')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ]);
    }

    public function test_will_followers_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->get('/api/v1/user/followers', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ]);
    }

    public function test_get_followers_unauth_is_401(): void
    {
        $this
            ->get('/api/v1/user/followers')
            ->assertStatus(401);
    }

    public function test_get_followers_empty_is_200(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/user/followers')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ]);
    }

    public function test_will_get_blockers_user_from_me(): void
    {
        $data = [
            'user_id' => 400,
        ];

        $this->authUserId(100)->get('/api/v1/user/getBlockers', $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
                'page',
                'total',
            ]);
    }

    public function test_get_blockers_user_unauth_is_401(): void
    {
        $this
            ->get('/api/v1/user/getBlockers')
            ->assertStatus(401);
    }

    public function test_get_blockers_user_empty_is_200(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/user/getBlockers')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ]);
    }
}
