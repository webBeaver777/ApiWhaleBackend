<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class IsLevelActiveTest extends UserBase
{
    /**
     * Test islevelactive.
     */
    public function test_deprecated_islevelactive_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/islevelactive?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
            ]);
    }
}
