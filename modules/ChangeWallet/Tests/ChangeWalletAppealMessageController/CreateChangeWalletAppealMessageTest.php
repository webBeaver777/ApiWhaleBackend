<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletAppealMessageController;

use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Tests\ChangeWalletAppealBase;

class CreateChangeWalletAppealMessageTest extends ChangeWalletAppealBase
{
    public function test_create_change_wallet_appeal_message(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->where('status', ChangeWalletAppeal::STATUS_NEW)->first();

        $this->authUserId(400)
            ->post('/api/v1/inner-balance/appeal/messages/'.$appeal->id.'/sendMessage', [
                'message' => 'Test description',
            ])
            ->assertStatus(201);
    }

    public function test_create_change_wallet_appeal_message_invalid(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->where('status', ChangeWalletAppeal::STATUS_NEW)->first();

        $this->authUserId(400)
            ->post('/api/v1/inner-balance/appeal/messages/'.$appeal->id.'/sendMessage')
            ->assertStatus(422);
    }

    public function test_create_change_wallet_appeal_message_unauth(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->where('status', ChangeWalletAppeal::STATUS_NEW)->first();

        $this
            ->post('/api/v1/inner-balance/appeal/messages/'.$appeal->id.'/sendMessage')
            ->assertStatus(401);
    }
}
