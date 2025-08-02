<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Tests\PostBase;

class IndexTest extends PostBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_posts_is_200()
    {
        $this
            ->get('/api/v1/posts')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'all_posts' => [
                        '*' => [
                            'id',
                        ],
                    ],
                ],
            ]);
    }

    /**
     * Test if client auth
     */
    public function test_get_list_for_user_posts_is_200()
    {
        $this
            ->authUserId(100)
            ->get('/api/v1/posts')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'all_posts' => [
                        '*' => [
                            'id',
                        ],
                    ],
                ],
            ]);
    }

    public function test_get_list_for_failed_token()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer failedToken1234567',
        ])->get('/api/v1/posts');

        $response->assertStatus(200);
    }
}
