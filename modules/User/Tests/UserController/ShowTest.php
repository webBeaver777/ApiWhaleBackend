<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Tests\UserBase;

class ShowTest extends UserBase
{
    /**
     * Test user item.
     */
    public function test_get_user_item_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/users/400')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }
}
