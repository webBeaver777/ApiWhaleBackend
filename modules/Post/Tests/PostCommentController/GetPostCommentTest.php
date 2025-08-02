<?php

namespace Modules\Post\Tests\PostCommentController;

use Modules\Post\Models\Post;
use Modules\Post\Tests\PostCommentBase;

class GetPostCommentTest extends PostCommentBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_post_comments_is_200()
    {
        $post = Post::first();

        $this
            ->authUserId(100)
            ->get('/api/v1/post-comments?post_id='.$post->id)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'content',
                        'author',
                        'created_at',
                        'child_comments',
                    ],
                ],
            ]);
    }
}
