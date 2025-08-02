<?php

declare(strict_types=1);

namespace Modules\Blockchain\Tests\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Blockchain\Models\Blockchain;

class BlockchainSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем три тестовые транзакции
        Blockchain::query()->insert([
            [
                'user' => Str::random(32),
                'inviter' => Str::random(32),
                'hash' => Str::random(32),
            ],
            [
                'user' => Str::random(32),
                'inviter' => Str::random(32),
                'hash' => Str::random(32),
            ],
            [
                'user' => Str::random(32),
                'inviter' => Str::random(32),
                'hash' => Str::random(32),
            ],
        ]);
    }
}
