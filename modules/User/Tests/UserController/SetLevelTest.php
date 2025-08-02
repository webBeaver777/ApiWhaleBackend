<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class SetLevelTest extends UserBase
{
    /**
     * Test setlevel.
     */
    public function test_deprecated_setlevel_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/setlevel?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
            ]);
    }
}
