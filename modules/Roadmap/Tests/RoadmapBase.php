<?php

namespace Modules\Roadmap\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Roadmap\Tests\Seeders\RoadmapSeeder;
use Tests\TestCase;

class RoadmapBase extends TestCase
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

        $this->seed(RoadmapSeeder::class);
    }
}
