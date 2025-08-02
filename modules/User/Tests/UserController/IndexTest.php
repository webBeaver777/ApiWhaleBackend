<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Tests\UserBase;

class IndexTest extends UserBase
{
    public function test_get_list_of_users_unauth_401()
    {
        $this
            ->get('/api/v1/users')
            ->assertStatus(401);
    }

    /**
     * Test user list.
     */
    public function test_get_list_of_users_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/users')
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
