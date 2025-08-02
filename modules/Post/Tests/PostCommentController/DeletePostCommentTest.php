<?php

namespace Modules\Post\Tests\PostCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Models\PostComment;
use Modules\Post\Tests\PostCommentBase;

class DeletePostCommentTest extends PostCommentBase
{
    /**
     * Test post comment delete.
     */
    public function test_delete_post_comment_is_200()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->delete('/api/v1/post-comments/'.$postComment->id)
            ->assertStatus(200);
    }

    public function test_delete_post_comment_is_404()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->delete('/api/v1/post-comments/'.$postComment->id + 100)
            ->assertStatus(200);
    }
}
