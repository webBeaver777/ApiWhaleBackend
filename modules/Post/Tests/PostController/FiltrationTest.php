<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Tests\PostBase;

class FiltrationTest extends PostBase
{
    /**
     * Test filtration
     */
    public function test_categories_filtration_status_is_200(): void
    {
        $this
            ->get('/api/v1/filtration/posts')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                    ],
                ],
            ]);
    }
}
