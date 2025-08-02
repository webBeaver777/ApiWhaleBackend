<?php

namespace Modules\Post\Tests\PostAnswerCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Models\PostComment;
use Modules\Post\Tests\PostCommentBase;

class CreatePostAnswerCommentTest extends PostCommentBase
{
    /**
     * Test post comment create.
     */
    public function test_create_post_answer_comment_is_201()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post/answer-comments/'.$postComment->id.'/create', [
                'content' => 'Test comment',
            ])
            ->assertStatus(201);
    }

    /**
     * Test post comment create.
     */
    public function test_delete_invalid_post_answer_comment_is_422()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post/answer-comments/'.$postComment->id.'/create', [
            ])
            ->assertStatus(422);
    }
}
