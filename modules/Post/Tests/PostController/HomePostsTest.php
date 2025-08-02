<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Tests\PostBase;

class HomePostsTest extends PostBase
{
    /**
     * Test home posts
     */
    public function test_home_posts_status_is_200(): void
    {
        $this
            ->get('/api/v1/home/posts')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'news_posts' => [
                        '*' => [
                            'id',
                        ],
                    ],
                    'events_posts' => [
                        '*' => [
                            'id',
                        ],
                    ],
                ],
            ]);
    }
}
