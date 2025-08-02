<?php

namespace Modules\ChangeWallet\Tests\ChangeWalletController;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Tests\ChangeWalletBase;
use Modules\User\Models\User;

class UpdateChangeWalletTest extends ChangeWalletBase
{
    public function test_disable_second_change_wallet(): void
    {

        // create first active application
        $wallet = new ChangeWallet;
        $wallet->user_id = 400;
        $wallet->save();

        // try to create second active application
        try {
            $wallet = new ChangeWallet;
            $wallet->user_id = 400;
            $wallet->save();
        } catch (\Exception $e) {
            $this->assertInstanceOf(ValidationException::class, $e);
        }

    }

    public function test_change_wallet_flow(): void
    {
        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet')
            ->assertStatus(201)
            ->assertJsonFragment([
                'status' => 'None',
                'data' => [],
            ]);

        $this->blockInnerBalance();

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet')
            ->assertStatus(200)
            ->assertJsonFragment([
                'status' => 'Blocked',
                'data' => [
                    'new_account' => null,
                    'mode' => null,
                ],
            ]);

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet', [
                'new_account' => $this->str_random(42),
                'mode' => 'global',
            ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'link',
                    'new_account',
                    'mode',
                ],
            ])
            ->assertJsonFragment([
                'status' => 'Verification',
            ]);

        $this->verification('pending');

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'new_account',
                ],
            ])
            ->assertJsonFragment([
                'status' => 'Waiting',
            ]);

        $this->verification('completed');

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'new_account',
                ],
            ])
            ->assertJsonFragment([
                'status' => 'Waiting',
            ]);

        $this->verification('completed', 1);

        $this->authUserId(400)
            ->put('/api/v1/inner-balance/wallet')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'new_account',
                ],
            ])
            ->assertJsonFragment([
                'status' => 'InWork',
            ]);
    }

    public function test_unauth(): void
    {
        $this->put('/api/v1/inner-balance/wallet')
            ->assertStatus(401);
    }

    private function blockInnerBalance()
    {
        return $this->authUserId(400)
            ->put('/api/v1/inner-balance/update', [
                'blocked' => true,
                'hash' => Str::uuid()->toString(),
            ])
            ->assertStatus(200);
    }

    private function verification(string $status, int $verified = 0)
    {
        $verification = User::find(400)->verification;

        $verification->status = $status;
        $verification->verified = $verified;

        $verification->save();
    }

    private function str_random($length = 16)
    {
        $pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

        return substr(str_shuffle(str_repeat($pool, 5)), 0, $length);
    }
}
