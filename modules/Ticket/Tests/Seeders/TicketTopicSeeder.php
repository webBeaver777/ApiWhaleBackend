<?php

namespace Modules\Ticket\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Ticket\Models\TicketTopic;

class TicketTopicSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        TicketTopic::factory()
            ->count(5)
            ->create();
    }
}
