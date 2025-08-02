<?php

namespace Modules\Ticket\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Ticket\Models\Faq;

class FaqSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Faq::factory()
            ->count(5)
            ->create();
    }
}
