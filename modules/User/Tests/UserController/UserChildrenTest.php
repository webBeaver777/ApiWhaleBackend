<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class UserChildrenTest extends UserBase
{
    /**
     * Test userChildren.
     */
    public function test_user_children_is_200()
    {
        $user = User::all()->random();

        $this
            ->get('/api/v1/users/methods/userChildren?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'account',
                    'count',
                ],
            ]);
    }
}
