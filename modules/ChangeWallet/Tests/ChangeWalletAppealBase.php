<?php

namespace Modules\ChangeWallet\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\ChangeWallet\Tests\Seeders\ChangeWalletAppealMessageSeeder;
use Modules\ChangeWallet\Tests\Seeders\ChangeWalletAppealSeeder;
use Modules\ChangeWallet\Tests\Seeders\ChangeWalletSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class ChangeWalletAppealBase extends TestCase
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
        $this->seed(ChangeWalletSeeder::class);
        $this->seed(ChangeWalletAppealSeeder::class);
        $this->seed(ChangeWalletAppealMessageSeeder::class);
    }
}
