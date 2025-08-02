<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletController;

use Illuminate\Support\Str;
use Modules\ChangeWallet\Tests\ChangeWalletBase;
use Modules\User\Models\User;

class UpdateInnerBalanceTest extends ChangeWalletBase
{
    public function test_block_inner_balance_unauth_401(): void
    {
        $this->put('/api/v1/inner-balance/update')
            ->assertStatus(401);
    }

    public function test_block_inner_balance_required_status_422(): void
    {
        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update')
            ->assertStatus(422);
    }

    public function test_block_inner_balance_200(): void
    {
        $hash = Str::uuid()->toString();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => true,
                'hash' => $hash,
            ])
            ->assertStatus(200)
            ->assertJsonFragment([
                'blocked' => true,
                'hash' => $hash,
            ]);
    }

    public function test_unblock_inner_balance_200(): void
    {
        $hash = Str::uuid()->toString();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => false,
                'hash' => $hash,
            ])
            ->assertStatus(200)
            ->assertJsonFragment([
                'blocked' => false,
                'hash' => $hash,
            ]);
    }

    public function test_user_inner_balance_status_return_exists_200(): void
    {
        $hash = Str::uuid()->toString();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => true,
                'hash' => $hash,
            ])
            ->assertStatus(200);

        $this->assertEquals(1, User::find(400)->inner_balance->blocked);

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => false,
                'hash' => $hash,
            ])
            ->assertStatus(200);

        $this->assertEquals(1, User::find(400)->inner_balance->blocked);
    }

    public function test_user_inner_balance_status_200(): void
    {
        $hash = Str::uuid()->toString();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => true,
                'hash' => $hash,
            ])
            ->assertStatus(200);

        $this->assertEquals(1, User::find(400)->inner_balance->blocked);

        $hash = Str::uuid()->toString();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => false,
                'hash' => $hash,
            ])
            ->assertStatus(200);

        $this->assertEquals(0, User::find(400)->inner_balance->blocked);
    }
}
