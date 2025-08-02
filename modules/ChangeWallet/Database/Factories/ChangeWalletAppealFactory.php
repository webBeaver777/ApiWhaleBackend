<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

class ChangeWalletAppealFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ChangeWalletAppeal::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $wallet = ChangeWallet::whereUserId(400)->first();

        return [
            'wallet_id' => $wallet->id,
            'status' => ChangeWalletAppeal::STATUS_NEW,
            'description' => $this->faker->sentence(),
        ];
    }
}
