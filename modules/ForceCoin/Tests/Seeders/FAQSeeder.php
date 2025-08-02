<?php

namespace Modules\ForceCoin\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ForceCoin\Models\FAQ;

class FAQSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        FAQ::factory()
            ->count(7)
            ->create();
    }
}
