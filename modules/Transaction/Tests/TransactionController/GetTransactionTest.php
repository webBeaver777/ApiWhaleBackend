<?php

namespace Modules\Transaction\Tests\TransactionController;

use Modules\Transaction\Tests\TransactionBase;
use Modules\User\Models\User;

class GetTransactionTest extends TransactionBase
{
    /**
     * Test transaction list by account.
     */
    public function test_get_list_of_transactions_by_account_is_200()
    {
        $user = User::find(400);

        $this
            ->get('/api/v1/transactions/get?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                    ],
                ],
            ]);
    }
}
