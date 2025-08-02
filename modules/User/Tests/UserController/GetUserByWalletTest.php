<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class GetUserByWalletTest extends UserBase
{
    /**
     * Test userbywallet.
     */
    public function test_userbywallet_is_200()
    {
        $user = User::all()->random();

        $this
            ->get('/api/v1/users/methods/userbywallet?wallet='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'status',
                    'user' => [
                        'id',
                    ],
                ],
            ]);
    }
}
