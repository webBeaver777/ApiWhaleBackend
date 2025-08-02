<?php

namespace Modules\About\Tests\AboutController;

use Modules\About\Tests\AboutBase;

class IndexTest extends AboutBase
{
    public function test_index_200(): void
    {
        $this
            ->get('api/v1/about/')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'language',
                    ],
                ],
            ])
            ->assertStatus(200);
    }
}
