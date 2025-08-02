<?php

namespace Modules\Post\Tests\PostAnswerCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Tests\PostCommentBase;

class DeletePostAnswerCommentTest extends PostCommentBase
{
    /**
     * Test post answer comment delete.
     */
    public function test_delete_post_answer_comment_is_200()
    {
        $postAnswerComment = PostAnswerComment::first();

        $this
            ->authUserId(100)
            ->delete('/api/v1/post/answer-comments/'.$postAnswerComment->id.'/delete/')
            ->assertStatus(200);
    }

    public function test_delete_post_answer_comment_is_404()
    {
        $postAnswerComment = PostAnswerComment::first();

        $this
            ->authUserId(100)
            ->delete('/api/v1/post/answer-comments/'.$postAnswerComment->id + 100 .'/delete/')
            ->assertStatus(404);
    }
}
