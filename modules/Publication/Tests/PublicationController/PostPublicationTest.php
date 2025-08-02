<?php

namespace Modules\Publication\Tests\PublicationController;

use Modules\Publication\Models\Publication;
use Modules\Publication\Tests\PublicationBase;

class PostPublicationTest extends PublicationBase
{
    public function test_response_for_route_publication_store(): void
    {
        $data = [
            'content' => 'Context',
        ];
        $this->authUserId(400)
            ->post('/api/v1/publications', $data)
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'content',
                    'image_desktop',
                    'image_mobile',
                    'created_at',
                    'creator',
                ],
            ]);
    }

    public function test_response_for_route_publication_store_unauth(): void
    {
        $data = [
            'content' => 'Context',
        ];
        $this
            ->post('/api/v1/publications', $data)
            ->assertStatus(401);
    }

    public function test_response_for_route_publication_store_invalid(): void
    {
        $data = [];
        $this->authUserId(400)
            ->post('/api/v1/publications', $data)
            ->assertStatus(422);
    }

    public function test_response_for_route_publication_update(): void
    {
        $publication = Publication::first();

        $data = ['content' => 'Test'];

        $this->authUserId(400)
            ->post('/api/v1/publications/'.$publication->id, $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'content',
                    'image_desktop',
                    'image_mobile',
                    'created_at',
                ],
            ]);
    }

    public function test_response_for_route_publication_update_unauth(): void
    {
        $publication = Publication::first();

        $data = ['content' => 'Test'];

        $this
            ->post('/api/v1/publications/'.$publication->id, $data)
            ->assertStatus(401);
    }

    public function test_response_for_route_publication_like(): void
    {
        $publication = Publication::first();

        $this->authUserId(400)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                    'my_like',
                ],
            ]);
    }

    public function test_response_for_route_publication_like_unauth(): void
    {
        $publication = Publication::first();

        $this
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(401);
    }
}
