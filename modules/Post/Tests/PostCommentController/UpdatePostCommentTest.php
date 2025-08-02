<?php

namespace Modules\Post\Tests\PostCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Models\PostComment;
use Modules\Post\Tests\PostCommentBase;

class UpdatePostCommentTest extends PostCommentBase
{
    /**
     * Test post comment create.
     */
    public function test_update_post_comment_is_200()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->put('/api/v1/post-comments', [
                'content' => 'Updated test comment',
                'comment_id' => $postComment->id,
            ])
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [
                'id',
                'content',
                'author',
                'created_at',
            ]]);

        $postComment->refresh();

        $this->assertEquals($postComment->content, 'Updated test comment');
    }

    /**
     * Test post comment create.
     */
    public function test_update_invalid_post_comment_is_422()
    {
        $postComment = PostComment::first();

        $this
            ->authUserId(100)
            ->put('/api/v1/post-comments', [
                'content' => 'Post',
                'comment_id' => $postComment->id,
            ])
            ->assertStatus(422);
    }
}
