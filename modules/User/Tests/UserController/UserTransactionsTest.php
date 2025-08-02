<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class UserTransactionsTest extends UserBase
{
    /**
     * Test transactions
     */
    public function test_transactions_is_200()
    {
        $user = User::all()->random();

        $this
            ->get('/api/v1/users/methods/transactions?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data',
            ]);
    }
}
