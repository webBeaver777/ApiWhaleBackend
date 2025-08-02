<?php

namespace Modules\ForceCoin\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ForceCoin\Models\Roadmap;

class RoadmapSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Roadmap::factory()
            ->count(10)
            ->create();
    }
}
