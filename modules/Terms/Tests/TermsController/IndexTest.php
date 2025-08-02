<?php

namespace Modules\Terms\Tests\TermsController;

use Modules\Roadmap\Tests\RoadmapBase;

class IndexTest extends RoadmapBase
{
    public function test_index_200()
    {
        $this
            ->get('api/v1/terms')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'language' => [
                            'title',
                            'content',
                        ],
                    ],
                ],
            ])
            ->assertStatus(200);
    }
}
