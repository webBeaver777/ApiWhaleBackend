<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class GetParentsCountTest extends UserBase
{
    /**
     * Test getparentscount.
     */
    public function test_getparentscount_is_200()
    {
        $this
            ->post('/api/v1/users/methods/getparentscount', [
                'account' => User::find(100)->account,
            ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                ],
            ]);
    }
}
