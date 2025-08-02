<?php

namespace Modules\Ticket\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Ticket\Models\FaqCategory;

class FaqCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        FaqCategory::factory()
            ->count(2)
            ->create();
    }
}
