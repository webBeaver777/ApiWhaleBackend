<?php

namespace Modules\WalletHistory\Tests\WalletHistoryController;

use Modules\WalletHistory\Tests\WalletHistoryBase;

class SetWalletHistoryTest extends WalletHistoryBase
{
    public function test_set_wallet_history_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/wallet-history')
            ->assertStatus(401);
    }

    public function test_set_wallet_history_empty_is_422(): void
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/wallet-history')
            ->assertStatus(422);
    }

    public function test_a_wallet_history_can_be_stored(): void
    {
        $this->withoutExceptionHandling();

        $data = [
            'title' => 'Transfer to inner balance',
            'amount' => 777,
            'amount_type' => 'Dai',
            'status' => 'Successfully',
            'type' => 'wallet',
        ];

        $this->authUserId(100)->post('/api/v1/wallet-history', $data)
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'amount',
                    'amount_type',
                    'status',
                    'type',
                    'created_at',
                ],
            ]);
    }

    public function test_a_wallet_history_stored_incomplete_data(): void
    {
        $this->authUserId(100)->post('/api/v1/wallet-history')
            ->assertJsonValidationErrors([
                'title',
                'amount',
                'amount_type',
                'status',
                'type',
            ])
            ->assertStatus(422);
    }
}
