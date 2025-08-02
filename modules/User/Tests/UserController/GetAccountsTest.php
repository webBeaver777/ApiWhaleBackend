<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class GetAccountsTest extends UserBase
{
    /**
     * Test get-accounts.
     */
    public function test_get_accounts_is_200()
    {
        $this
            ->post('/api/v1/users/methods/get-accounts', [
                'accounts' => [
                    User::find(100)->account,
                    User::find(400)->account,
                ],
            ])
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
