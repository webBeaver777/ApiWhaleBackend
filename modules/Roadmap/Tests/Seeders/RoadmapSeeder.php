<?php

namespace Modules\Roadmap\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Roadmap\Models\Roadmap;

class RoadmapSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Roadmap::insert([
            [
                'title' => 'First event',
                'done' => false,
            ],
            [
                'title' => 'Second event',
                'done' => true,
            ],
            [
                'title' => 'Third event',
                'done' => false,
            ],
        ]);
    }
}
