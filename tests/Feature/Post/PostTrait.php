<?php

namespace Tests\Feature\Post;

use Illuminate\Testing\TestResponse;
use Modules\Post\Models\Post;

trait PostTrait
{
    public function createPost()
    {
        return Post::create([
            'name' => 'Test post first',
            'img' => 'test.jpg',
            'body' => 'Test body',
            'name_ru' => 'name_ru test',
            'body_ru' => 'body_ru test',
        ]);
    }

    public function createPostComment($user_id, $post): TestResponse
    {
        return $this->authUserId($user_id)
            ->post('/api/v1/post-comments/', [
                'post_id' => $post->id,
                'content' => 'This is first comment',
            ])
            ->assertStatus(201);
    }

    public function createPostCommentAnswer($user_id, $comment): TestResponse
    {
        $commentId = json_decode($comment->getContent(), true)['data']['id'];

        return $this->authUserId($user_id)
            ->post('/api/v1/post/answer-comments/'.$commentId.'/create', [
                'content' => 'This is first answer comment',
            ])
            ->assertStatus(201);
    }
}
