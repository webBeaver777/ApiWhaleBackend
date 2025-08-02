<?php

namespace Modules\WalletHistory\Tests\WalletHistoryController;

use Modules\WalletHistory\Tests\WalletHistoryBase;

class GetWalletHistoryTest extends WalletHistoryBase
{
    public function test_response_for_route_wallet_history_is_wallet_history_index(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/wallet-history')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'amount',
                        'amount_type',
                        'status',
                        'type',
                        'created_at',
                    ],
                ],
            ]);
    }
}
