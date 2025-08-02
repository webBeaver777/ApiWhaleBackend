<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Tests\UserBase;

class GetMyFollowersTest extends UserBase
{
    /**
     * Test get-structure-followers.
     */
    public function test_my_followers_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/users/methods/myfollowers')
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
