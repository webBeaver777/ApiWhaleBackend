<?php

namespace Modules\Ticket\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Ticket\Models\Ticket;

class TicketSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Ticket::factory()
            ->count(10)
            ->create();
    }
}
