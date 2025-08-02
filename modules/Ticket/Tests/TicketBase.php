<?php

namespace Modules\Ticket\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Ticket\Tests\Seeders\FaqCategorySeeder;
use Modules\Ticket\Tests\Seeders\FaqSeeder;
use Modules\Ticket\Tests\Seeders\TicketSeeder;
use Modules\Ticket\Tests\Seeders\TicketStatusSeeder;
use Modules\Ticket\Tests\Seeders\TicketTopicSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TicketBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->seed(FaqCategorySeeder::class);
        $this->seed(FaqSeeder::class);

        $this->seed(TicketStatusSeeder::class);
        $this->seed(TicketTopicSeeder::class);
        $this->seed(TicketSeeder::class);
    }
}
