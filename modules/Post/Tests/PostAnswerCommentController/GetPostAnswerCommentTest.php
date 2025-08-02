<?php

namespace Modules\Post\Tests\PostAnswerCommentController;

use Modules\Post\Models\PostComment;
use Modules\Post\Tests\PostCommentBase;

class GetPostAnswerCommentTest extends PostCommentBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_post_answer_comments_is_200()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->get('/api/v1/post/answer-comments/'.$postComment->id)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'content',
                        'author',
                        'post_comment_id',
                        'created_at',
                    ],
                ],
            ]);
    }
}
