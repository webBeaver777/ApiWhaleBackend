<?php

namespace Modules\Search\Tests\SearchController;

use Modules\Search\Tests\SearchBase;

class GetUsersTest extends SearchBase
{
    public function test_search_auth_401(): void
    {
        $this
            ->get('/api/v1/search/users?term=test')
            ->assertStatus(401);
    }

    /**
     * Test search by name
     */
    public function test_search_by_name(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/search/users?term=searchName')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'total' => 1,
                    'users' => [
                        [
                            'name' => 'searchName',
                        ],
                    ],
                ],
            ]);
    }

    /**
     * Test search by nickname
     */
    public function test_search_by_nickname(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/search/users?term=searchNickname')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'total' => 1,
                    'users' => [
                        [
                            'nickname' => 'searchNickname',
                        ],
                    ],
                ],
            ]);
    }

    /**
     * Test search by account
     */
    public function test_search_by_account(): void
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/search/users?term=searchAccount')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'total' => 1,
                    'users' => [
                        [
                            'account' => 'searchAccount',
                        ],
                    ],
                ],
            ]);
    }
}
