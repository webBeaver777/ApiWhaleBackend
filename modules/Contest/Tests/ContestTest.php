<?php

namespace Modules\Contest\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Contest\Tests\Seeders\ContestSeeder;
use Tests\TestCase;

class ContestTest extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(ContestSeeder::class);
    }

    public function test_response_for_route_contest_is_contest_index(): void
    {
        $this->get('/api/v1/contest')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'status',
                        'img',
                        'title' => [],
                        'content' => [],
                        'date_to',
                        'date_of',
                    ],
                ],
            ]);
    }
}
