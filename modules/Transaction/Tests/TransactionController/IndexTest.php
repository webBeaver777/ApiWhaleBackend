<?php

namespace Modules\Transaction\Tests\TransactionController;

use Modules\Transaction\Tests\TransactionBase;

class IndexTest extends TransactionBase
{
    /**
     * Test transaction list all.
     */
    public function test_list_of_transactions_all_is_200()
    {
        $this
            ->get('/api/v1/transactions')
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
