<?php

namespace Modules\ForceCoin\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\ForceCoin\Tests\Seeders\AboutSeeder;
use Modules\ForceCoin\Tests\Seeders\FAQSeeder;
use Modules\ForceCoin\Tests\Seeders\RoadmapSeeder;
use Modules\ForceCoin\Tests\Seeders\SmartContractsSeeder;
use Tests\TestCase;

class ForceCoinBase extends TestCase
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

        $this->seed(FAQSeeder::class);
        $this->seed(AboutSeeder::class);
        $this->seed(RoadmapSeeder::class);
        $this->seed(SmartContractsSeeder::class);
    }
}
