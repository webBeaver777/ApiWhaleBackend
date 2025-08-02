<?php

namespace Modules\Publication\Tests\CommentController;

use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Tests\PublicationCommentBase;

class PostPublicationCommentTest extends PublicationCommentBase
{
    public function test_response_for_route_publication_comment_store(): void
    {
        $data = [
            'content' => 'Context',
        ];

        $publication = Publication::first();

        $this->authUserId(400)
            ->post('/api/v1/comments/'.$publication->id.'/create', $data)
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'content',
                    'publication_id',
                    'author',
                    'created_at',
                ],
            ]);
    }

    public function test_response_for_route_publication_comment_store_unauth(): void
    {
        $data = [
            'content' => 'Context',
        ];

        $publication = Publication::first();

        $this
            ->post('/api/v1/comments/'.$publication->id.'/create', $data)
            ->assertStatus(401);
    }

    public function test_response_for_route_publication_comment_store_invalid(): void
    {
        $data = [];

        $publication = Publication::first();

        $this->authUserId(400)
            ->post('/api/v1/comments/'.$publication->id.'/create', $data)
            ->assertStatus(422);
    }

    public function test_response_for_route_publication_comment_update(): void
    {
        $publicationComment = PublicationComment::first();

        $data = ['content' => 'Test'];

        $this->authUserId(400)
            ->post('/api/v1/comments/edit/'.$publicationComment->id, $data)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'content',
                    'publication_id',
                    'author',
                    'created_at',
                ],
            ]);
    }

    public function test_response_for_route_publication_comment_update_unauth(): void
    {
        $publicationComment = PublicationComment::first();

        $data = ['content' => 'Test'];

        $this
            ->post('/api/v1/comments/edit/'.$publicationComment->id, $data)
            ->assertStatus(401);
    }

    public function test_response_for_route_publication_comment_update_invalid(): void
    {
        $publicationComment = PublicationComment::first();

        $data = [];

        $this->authUserId(400)
            ->post('/api/v1/comments/edit/'.$publicationComment->id, $data)
            ->assertStatus(422);
    }
}
