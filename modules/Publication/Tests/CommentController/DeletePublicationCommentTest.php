<?php

namespace Modules\Publication\Tests\CommentController;

use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Tests\PublicationCommentBase;

class DeletePublicationCommentTest extends PublicationCommentBase
{
    public function test_response_for_route_publication_comment_delete(): void
    {
        $publicationComment = PublicationComment::first();

        $this->authUserId(400)
            ->delete('/api/v1/comments/delete/'.$publicationComment->id)
            ->assertStatus(200);
    }

    public function test_response_for_route_publication_comment_delete_invalid(): void
    {
        $publicationComment = PublicationComment::first();

        $this->authUserId(400)
            ->delete('/api/v1/comments/delete/'.(int) $publicationComment->id + 100)
            ->assertStatus(404);
    }

    public function test_response_for_route_publication_comment_delete_unauth(): void
    {
        $publicationComment = PublicationComment::first();

        $this
            ->delete('/api/v1/comments/delete/'.$publicationComment->id)
            ->assertStatus(401);
    }
}
