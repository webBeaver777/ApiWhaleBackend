<?php

namespace Modules\Post\Tests\PostAnswerCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Tests\PostCommentBase;

class UpdatePostAnswerCommentTest extends PostCommentBase
{
    /**
     * Test post comment create.
     */
    public function test_update_post_answer_comment_is_200()
    {
        $postAnswerComment = PostAnswerComment::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post/answer-comments/'.$postAnswerComment->id.'/edit/', [
                'content' => 'Updated test comment',
            ])
            ->assertStatus(200);

        $postAnswerComment->refresh();

        $this->assertEquals($postAnswerComment->content, 'Updated test comment');
    }

    /**
     * Test post comment create.
     */
    public function test_update_invalid_post_answer_comment_is_422()
    {
        $postAnswerComment = PostAnswerComment::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post/answer-comments/'.$postAnswerComment->id.'/edit/')
            ->assertStatus(422);
    }
}
