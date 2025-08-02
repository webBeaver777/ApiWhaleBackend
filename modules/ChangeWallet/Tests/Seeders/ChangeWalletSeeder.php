<?php

namespace Modules\ChangeWallet\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ChangeWallet\Models\ChangeWallet;

class ChangeWalletSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        ChangeWallet::factory()
            ->count(10)
            ->create();
    }
}
