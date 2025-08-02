<?php

namespace Modules\ChangeWallet\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

class ChangeWalletAppealSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        ChangeWalletAppeal::factory()
            ->count(1)
            ->create();
    }
}
