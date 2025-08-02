<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ChangeWallet\Models\ChangeWallet;

class ChangeWalletFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ChangeWallet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 400,
        ];
    }
}
