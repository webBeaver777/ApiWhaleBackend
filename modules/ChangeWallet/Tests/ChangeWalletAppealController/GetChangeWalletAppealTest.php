<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletAppealController;

use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Tests\ChangeWalletAppealBase;

class GetChangeWalletAppealTest extends ChangeWalletAppealBase
{
    public function test_get_change_wallet_appeal(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/inner-balance/appeal')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'status',
                        'description',
                        'wallet_id',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_not_auth()
    {
        $this
            ->get('/api/v1/inner-balance/appeal')
            ->assertStatus(401);
    }

    public function test_get_change_wallet_appeal_by_id(): void
    {
        $changeWalletAppeal = ChangeWalletAppeal::first();
        $this->authUserId(400)
            ->get('/api/v1/inner-balance/appeal', ['id' => $changeWalletAppeal->id])
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'status',
                        'description',
                        'wallet_id',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_not_auth_get_by_id()
    {
        $changeWalletAppeal = ChangeWalletAppeal::first();

        $this
            ->get('/api/v1/inner-balance/appeal', ['id' => $changeWalletAppeal->id])
            ->assertStatus(401);
    }
}
