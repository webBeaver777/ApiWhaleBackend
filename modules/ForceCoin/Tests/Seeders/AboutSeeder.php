<?php

namespace Modules\ForceCoin\Tests\Seeders;

use Illuminate\Database\Seeder;
use Modules\ForceCoin\Models\About;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        About::factory()
            ->count(10)
            ->create();
    }
}
