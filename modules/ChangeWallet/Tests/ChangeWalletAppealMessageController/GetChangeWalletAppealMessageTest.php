<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletAppealMessageController;

use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Tests\ChangeWalletAppealBase;

class GetChangeWalletAppealMessageTest extends ChangeWalletAppealBase
{
    public function test_get_change_wallet_appeal_messages(): void
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->where('status', ChangeWalletAppeal::STATUS_NEW)->first();

        $this->authUserId(400)
            ->get('/api/v1/inner-balance/appeal/messages/'.$appeal->id.'/index')
            ->assertStatus(200);
    }

    public function test_get_change_wallet_appeal_messages_not_auth()
    {
        $wallet = ChangeWallet::whereUserId(400)->first();
        $appeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->where('status', ChangeWalletAppeal::STATUS_NEW)->first();

        $this
            ->get('/api/v1/inner-balance/appeal/messages/'.$appeal->id.'/index')
            ->assertStatus(401);
    }
}
