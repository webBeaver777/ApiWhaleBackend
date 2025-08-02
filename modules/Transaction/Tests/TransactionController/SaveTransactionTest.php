<?php

namespace Modules\Transaction\Tests\TransactionController;

use Illuminate\Support\Str;
use Modules\Transaction\Tests\TransactionBase;
use Modules\User\Models\User;

class SaveTransactionTest extends TransactionBase
{
    /**
     * Test transaction save.
     */
    public function test_transaction_save_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/transactions/send-transaction', [
                'transactions' => [
                    [
                        'from' => $user->account,
                        'to' => $user->account,
                        'type' => 'simpleBuy',
                        'transaction_hash' => Str::random('16'),
                        'price' => 2.4,
                        'lvl' => 2,
                    ],
                ],
            ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'success',
                    'message',
                ],
            ]);
    }
}
