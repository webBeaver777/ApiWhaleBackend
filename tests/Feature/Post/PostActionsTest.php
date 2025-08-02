<?php

namespace Tests\Feature\Post;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Post\Models\Post;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PostActionsTest extends TestCase
{
    use DatabaseTruncation;
    use PostTrait;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->user1 = 401;
        $this->user2 = 402;
        $this->user3 = 403;
        $this->user4 = 404;
        $this->user5 = 405;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function test_post_like_dislike(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        // create post
        $post = $this->createPost();

        // 400 liked
        $this->authUserId(400)
            ->post('/api/v1/posts/'.$post->id.'/like')
            ->assertStatus(200);

        $user_actions_like = $this->getUserActions(400);
        $this->assertEquals(1, $user_actions_like['posts']['active_likes']);

        // 400 dislike
        $this->authUserId(400)
            ->post('/api/v1/posts/'.$post->id.'/like')
            ->assertStatus(200);

        $user_actions_dislike = $this->getUserActions(400);
        $this->assertEquals(0, $user_actions_dislike['posts']['active_likes']);
    }

    public function test_post_comment(): void
    {
        $post = $this->createPost();

        $this->createPostComment($this->user1, $post);

        $user_comment = $this->getUserActions($this->user1);

        $this->assertEquals(1, $user_comment['posts']['active_comments']);
    }

    public function test_post_comment_answer(): void
    {
        $post = $this->createPost();

        $comment = $this->createPostComment($this->user1, $post);

        $this->createPostCommentAnswer($this->user3, $comment);

        $user_comment_answer = $this->getUserActions($this->user3);

        $this->assertEquals(1, $user_comment_answer['posts']['active_answers']);
    }

    public function test_post_view(): void
    {
        $post = $this->createPost();

        $this->authUserId($this->user2)
            ->get('/api/v1/posts/'.$post->id)
            ->assertStatus(200);

        $this
            ->get('/api/v1/posts/'.$post->id)
            ->assertStatus(200);

        $this
            ->get('/api/v1/posts/'.$post->id)
            ->assertStatus(200);

        $user_view = $this->getUserActions($this->user2);

        $this->assertEquals(3, $user_view['posts']['active_views']);
    }
}
