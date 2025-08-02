<?php

namespace Modules\ChangeWallet\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\ChangeWallet\Models\ChangeWalletAppealMessage;

class ChangeWalletAppealMessageSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        ChangeWalletAppealMessage::factory()
            ->count(10)
            ->create();
    }
}
