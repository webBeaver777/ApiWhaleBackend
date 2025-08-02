<?php

declare(strict_types=1);

namespace Modules\WalletHistory\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\WalletHistory\Models\WalletHistory;

class WalletHistoryFactory extends Factory
{
    protected $model = WalletHistory::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'amount' => 777,
            'amount_type' => 'Dai',
            'status' => 'Successfully',
            'type' => 'wallet',
        ];
    }
}
