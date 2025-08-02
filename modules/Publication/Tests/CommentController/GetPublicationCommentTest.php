<?php

namespace Modules\Publication\Tests\CommentController;

use Modules\Publication\Tests\PublicationCommentBase;

class GetPublicationCommentTest extends PublicationCommentBase
{
    public function test_response_for_route_publication_comment_index(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/comments/'. 1)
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

    public function test_response_for_route_publication_comment_index_invalid(): void
    {
        $this->authUserId(400)
            ->get('/api/v1/comments/'. 100)
            ->assertStatus(404);
    }

    public function test_response_for_route_publication_comment_index_unauth(): void
    {
        $this
            ->get('/api/v1/comments/'. 1)
            ->assertStatus(401);
    }
}
