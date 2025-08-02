<?php

namespace Modules\Transaction\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Transaction\Models\Transaction;

class TransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Transaction::factory()
            ->count(10)
            ->create();
    }
}
