<?php

namespace Modules\Ticket\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Ticket\Models\TicketStatus;

class TicketStatusSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        TicketStatus::insert([
            [
                'title_en' => 'Opened',
                'title_ru' => 'Открыт',
                'title_ch' => 'Opened',
            ],
            [
                'title_en' => 'In Work',
                'title_ru' => 'В работе',
                'title_ch' => 'In Work',
            ],
            [
                'title_en' => 'Closed',
                'title_ru' => 'Закрыт',
                'title_ch' => 'Closed',
            ],
        ]);
    }
}
