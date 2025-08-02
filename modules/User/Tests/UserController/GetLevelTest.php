<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class GetLevelTest extends UserBase
{
    /**
     * Test getlevel.
     */
    public function test_deprecated_get_level_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/get-level?account='.$user->account)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
            ]);
    }
}
