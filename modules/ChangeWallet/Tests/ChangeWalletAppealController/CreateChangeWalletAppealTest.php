<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletAppealController;

use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Tests\ChangeWalletAppealBase;

class CreateChangeWalletAppealTest extends ChangeWalletAppealBase
{
    public function test_create_change_wallet_appeal(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();

        ChangeWalletAppeal::where('wallet_id', $wallet->id)->delete();

        $wallet->setStatus(Status::Blocked);
        $wallet->setStatus(Status::Verification);
        $wallet->setStatus(Status::Waiting);
        $wallet->setStatus(Status::InWork);

        $this->authUserId(400)
            ->post('/api/v1/inner-balance/appeal/create', [
                'description' => 'Test description',
            ])
            ->assertStatus(201)
            ->assertJsonFragment([
                'description' => 'Test description',
            ]);
    }

    public function test_create_change_wallet_appeal_invalid(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();

        ChangeWalletAppeal::where('wallet_id', $wallet->id)->delete();
        $this->authUserId(400)
            ->post('/api/v1/inner-balance/appeal/create')
            ->assertStatus(422);
    }

    public function test_create_change_wallet_appeal_unauth(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();

        ChangeWalletAppeal::where('wallet_id', $wallet->id)->delete();
        $this->post('/api/v1/inner-balance/appeal/create')
            ->assertStatus(401);
    }
}
