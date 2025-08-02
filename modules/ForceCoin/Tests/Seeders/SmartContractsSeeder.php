<?php

namespace Modules\ForceCoin\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ForceCoin\Models\SmartContract;

class SmartContractsSeeder extends Seeder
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
