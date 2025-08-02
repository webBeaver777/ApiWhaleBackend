<?php

namespace Modules\SmartContract\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\SmartContract\Models\SmartContract;

class SmartContractSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        SmartContract::factory()
            ->count(10)
            ->create();
    }
}
