<?php

namespace Modules\Post\Tests\PostCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Tests\PostCommentBase;

class CreatePostCommentTest extends PostCommentBase
{
    /**
     * Test post comment create.
     */
    public function test_create_post_comment_is_200()
    {
        $post = Post::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post-comments', [
                'content' => 'Test comment',
                'post_id' => $post->id,
            ])
            ->assertStatus(201)
            ->assertJsonStructure(['data' => [
                'id',
                'content',
                'author',
                'created_at',
            ]]);
    }

    /**
     * Test post comment create.
     */
    public function test_delete_invalid_post_comment_is_422()
    {
        $post = Post::first();

        $this
            ->authUserId(100)
            ->post('/api/v1/post-comments', [
                'content' => 'Test',
                'post_id' => $post->id,
            ])
            ->assertStatus(422);
    }
}
