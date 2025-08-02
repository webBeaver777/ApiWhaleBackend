<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Str;
use Modules\User\Models\User;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class Web3Test extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    /**
     * message  method.
     */
    public function test_message_is_200(): void
    {
        $this
            ->get('/api/v1/users/auth/message')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'message',
                ],
            ]);
    }

    /**
     * verify method validation.
     */
    public function test_verify_validation_422(): void
    {
        $this
            ->post('/api/v1/users/auth/verify')
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'address',
                    'signature',
                    'message',
                ],
            ]);
    }

    /**
     * verify method unverifyed.
     */
    public function test_verify_unverifyed_401(): void
    {
        $this
            ->post('/api/v1/users/auth/verify', [
                'address' => Str::uuid()->toString(),
                'signature' => Str::uuid()->toString(),
                'message' => 'This is verify message',
            ])
            ->assertStatus(401);
    }

    /**
     * verify method success.
     */
    public function test_verify_200(): void
    {
        $this->seed(UserSeeder::class);

        $verifyString = User::all()->random()->account;

        $this
            ->post('/api/v1/users/auth/verify', [
                'address' => $verifyString,
                'signature' => $verifyString,
                'message' => 'This is verify message',
            ])
            ->assertStatus(200);
    }
}
