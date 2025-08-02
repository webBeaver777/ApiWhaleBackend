<?php

namespace Modules\SmartContract\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\SmartContract\Tests\Seeders\SmartContractSeeder;
use Tests\TestCase;

class SmartContractBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SmartContractSeeder::class);
    }
}
