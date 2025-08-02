<?php

namespace Modules\ForceCoin\Tests\Controller;

use Modules\ForceCoin\Tests\ForceCoinBase;

class RoadmapIndexTest extends ForceCoinBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_roadmaps_is_200()
    {
        $this
            ->get('/api/v1/forcecoin/roadmap')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'name',
                    'progress',
                    'color',
                    'quarterly_date',
                    'sort_id',
                    'items',
                ],
            ]);
    }
}
