<?php

namespace Modules\WalletHistory\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Modules\WalletHistory\Tests\Seeders\WalletHistorySeeder;
use Tests\TestCase;

class WalletHistoryBase extends TestCase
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
        $this->seed(WalletHistorySeeder::class);
    }
}
