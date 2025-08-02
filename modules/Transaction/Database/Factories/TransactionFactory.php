<?php

declare(strict_types=1);

namespace Modules\Transaction\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Transaction\Models\Transaction;
use Modules\User\Models\User;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'from' => User::find(400)->account,
            'to' => User::find(401)->account,
            'type' => 'simpleBuy',
            'transaction_hash' => Str::random('16'),
            'price' => 2.09,
            'lvl' => 2,
        ];
    }
}
