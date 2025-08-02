<?php

namespace Modules\User\Tests\UserController;

use Modules\User\Tests\UserBase;

class PrivacyStoreTest extends UserBase
{
    /**
     * Test privacy store auth.
     */
    public function test_privacy_store_unauth_401()
    {
        $this
            ->post('/api/v1/user/privacy')
            ->assertStatus(401);
    }

    /**
     * Test privacy store no data send.
     */
    public function test_privacy_store_no_data_is_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/privacy')
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'tactile',
                    'nft',
                    'uniteverse',
                    'likes',
                ],
            ]);
    }

    /**
     * Test privacy store send only nft.
     */
    public function test_privacy_store_nft_is_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/privacy', [
                'nft' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'tactile',
                    'uniteverse',
                    'likes',
                ],
            ]);
    }

    /**
     * Test privacy store send all, one big then 2.
     */
    public function test_privacy_store_all_one_big_then_2_is_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/privacy', [
                'tactile' => 0,
                'nft' => 3,
                'uniteverse' => 1,
                'likes' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'nft',
                ],
            ]);
    }

    /**
     * Test privacy store send all success.
     */
    public function test_privacy_store_all_success_is_200()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/user/privacy', [
                'tactile' => 0,
                'nft' => 2,
                'uniteverse' => 1,
                'likes' => 1,
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    [
                        'name' => 'tactile',
                        'selected' => 0,
                    ],
                    [
                        'name' => 'nft',
                        'selected' => 2,
                    ],
                    [
                        'name' => 'uniteverse',
                        'selected' => 1,
                    ],
                    [
                        'name' => 'likes',
                        'selected' => 1,
                    ],
                ],
            ]);
    }
}
