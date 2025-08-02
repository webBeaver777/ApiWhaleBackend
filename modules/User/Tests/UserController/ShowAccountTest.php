<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class ShowAccountTest extends UserBase
{
    /**
     * Test getaccaount by id.
     */
    public function test_getaccaount_by_id_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/getaccaount?id='.$user->id)
            ->assertStatus(200)
            ->assertJson([
                'status' => 'done',
                'users' => [
                    'id' => $user->id,
                ],
            ]);
    }

    public function test_getaccaount_unknown_is_200()
    {
        $this
            ->post('/api/v1/users/methods/getaccaount?id=99999999999999')
            ->assertStatus(200)
            ->assertJson([
                'status' => 'error',
            ]);
    }

    /**
     * Test getaccaount by name.
     */
    public function test_getaccaount_by_name_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/getaccaount?name='.$user->name)
            ->assertStatus(200)
            ->assertJson([
                'status' => 'done',
                'users' => [
                    'id' => $user->id,
                ],
            ]);
    }

    /**
     * Test getaccaount by account.
     */
    public function test_getaccaount_by_account_is_200()
    {
        $user = User::all()->random();

        $this
            ->post('/api/v1/users/methods/getaccaount?account='.$user->account)
            ->assertStatus(200)
            ->assertJson([
                'status' => 'done',
                'users' => [
                    'id' => $user->id,
                ],
            ]);
    }
}
