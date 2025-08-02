<?php

namespace Modules\Publication\Tests\PublicationController;

use Modules\Publication\Tests\PublicationBase;

class GetPublicationTest extends PublicationBase
{
    public function test_response_for_route_publications_user_followers_index(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/publications-user-followers?limit=5')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'content',
                        'publication_id',
                        'author',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_response_for_route_publications_user_followers_index_unauth(): void
    {
        $this
            ->get('/api/v1/publications-user-followers?limit=5')
            ->assertStatus(401);
    }

    public function test_response_for_route_publications_liked_index(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/publications-liked/400?limit=5')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'content',
                        'publication_id',
                        'author',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_response_for_route_publications_liked_index_unauth(): void
    {
        $this
            ->get('/api/v1/publications-liked/400?limit=5')
            ->assertStatus(401);
    }

    public function test_response_for_route_publications_user_index(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/publications-user/400?limit=5')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'content',
                        'publication_id',
                        'author',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_response_for_route_publications_user_index_unauth(): void
    {
        $this
            ->get('/api/v1/publications-user/400?limit=5')
            ->assertStatus(401);
    }
}
