<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class IsAccountTest extends UserBase
{
    /**
     * Test isaccount.
     */
    public function test_isaccount_is_200()
    {
        $user = User::all()->random();

        $this
            ->get('/api/v1/users/methods/isaccount?id='.$user->account)
            ->assertStatus(200)
            ->assertContent('1');
    }

    public function test_isaccount_unknown_user_is_200()
    {
        $this
            ->get('/api/v1/users/methods/isaccount?id=99999999999')
            ->assertStatus(200)
            ->assertContent('0');
    }
}
