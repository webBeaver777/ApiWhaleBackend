<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Tests\UserBase;

class PrivacyShowTest extends UserBase
{
    /**
     * Test privacy show auth.
     */
    public function test_privacy_show_unauth_401()
    {
        $this
            ->get('/api/v1/user/privacy')
            ->assertStatus(401);
    }

    /**
     * Test privacy show.
     */
    public function test_privacy_show_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/user/privacy')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'name',
                    ],
                ],
            ]);
    }
}
