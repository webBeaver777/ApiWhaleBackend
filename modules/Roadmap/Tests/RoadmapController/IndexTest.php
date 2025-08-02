<?php

namespace Modules\Roadmap\Tests\RoadmapController;

use Modules\Roadmap\Tests\RoadmapBase;

class IndexTest extends RoadmapBase
{
    public function test_index_200()
    {
        $this
            ->get('api/v1/roadmap/landing')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'done',
                    ],
                ],
            ])
            ->assertStatus(200);
    }
}
