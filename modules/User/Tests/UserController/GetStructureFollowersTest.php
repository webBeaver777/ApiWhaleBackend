<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class GetStructureFollowersTest extends UserBase
{
    /**
     * Test get-structure-followers.
     */
    public function test_get_structure_followers_is_200()
    {
        $this
            ->post('/api/v1/users/methods/get-structure-followers', [
                'account' => [
                    User::find(100)->account,
                    User::find(400)->account,
                ],
            ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'users' => [
                    '*' => [
                        'id',
                    ],
                ],
            ]);
    }
}
