<?php

namespace Modules\Transaction\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Transaction\Tests\Seeders\TransactionSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TransactionBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(TransactionSeeder::class);
    }
}
