<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Tests\PostBase;

class LandingTest extends PostBase
{
    /**
     * Test landing post item
     */
    public function test_get_post_landing_item_is_200(): void
    {
        $this
            ->get('/api/v1/landing/posts')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'title' => [],
                    'content' => [],
                    'short_content' => [],
                    'image' => [],
                    'category' => [],
                    'type',
                    'created_at',
                    'is_favorite',
                    'views',
                    'likes',
                    'my_like',
                ]],
            ]);
    }
}
