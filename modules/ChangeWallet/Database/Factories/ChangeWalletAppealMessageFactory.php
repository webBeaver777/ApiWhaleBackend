<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Models\ChangeWalletAppealMessage;

class ChangeWalletAppealMessageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ChangeWalletAppealMessage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->first();

        return [
            'change_wallet_appeal_id' => $appeal->id,
            'user_id' => 400,
            'message' => $this->faker->sentence(),
            'is_read' => true,
            'admin_read' => false,
        ];
    }
}
