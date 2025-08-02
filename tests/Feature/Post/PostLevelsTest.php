<?php

namespace Tests\Feature\Post;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PostLevelsTest extends TestCase
{
    use DatabaseTruncation;
    use PostTrait;

    private mixed $user1;

    private mixed $user2;

    private mixed $user3;

    private mixed $user4;

    private mixed $user5;

    protected function migrateFreshUsing(): array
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

    public function test_posts_likes(): void
    {
        $active_likes_thresholds = config('gamification-thresholds.posts.active_likes');

        // create post
        $post = $this->createPost();

        // none level
        $this->setActions($this->user2, [
            'active_likes' => $active_likes_thresholds[0] - 2,
        ]);

        $this->authUserId($this->user2)
            ->post('/api/v1/posts/'.$post->id.'/like')
            ->assertStatus(200);

        $this->assertNull($this->getUserLevels($this->user2));

        // 1-st level
        $post1 = $this->createPost();

        $this->setActions($this->user3, [
            'active_likes' => $active_likes_thresholds[0],
        ]);

        $this->authUserId($this->user3)
            ->post('/api/v1/posts/'.$post1->id.'/like')
            ->assertStatus(200);

        $user_levels_1 = $this->getUserLevels($this->user3);
        $this->assertEquals(1, $user_levels_1['posts']['active_likes']);

        // 4-st level
        $post2 = $this->createPost();

        $this->setActions($this->user4, [
            'active_likes' => $active_likes_thresholds[3],
        ]);

        $this->authUserId($this->user4)
            ->post('/api/v1/posts/'.$post2->id.'/like')
            ->assertStatus(200);

        $user_levels_4 = $this->getUserLevels($this->user4);
        $this->assertEquals(4, $user_levels_4['posts']['active_likes']);
    }

    public function test_posts_comments(): void
    {
        $active_comments_thresholds = config('gamification-thresholds.posts.active_comments');

        // create post
        $post = $this->createPost();

        // none level
        $this->setActions($this->user1, [
            'active_comments' => $active_comments_thresholds[0] - 2,
        ]);

        $this->createPostComment($this->user1, $post);
        $this->assertNull($this->getUserLevels($this->user1));

        // 1-st level
        $this->setActions($this->user2, [
            'active_comments' => $active_comments_thresholds[0],
        ]);

        $this->createPostComment($this->user2, $post);

        $user_levels_1 = $this->getUserLevels($this->user2);
        $this->assertEquals(1, $user_levels_1['posts']['active_comments']);

        // 4-th level
        $this->setActions($this->user3, [
            'active_comments' => $active_comments_thresholds[3],
        ]);

        $this->createPostComment($this->user3, $post);

        $user_levels_4 = $this->getUserLevels($this->user3);
        $this->assertEquals(4, $user_levels_4['posts']['active_comments']);
    }

    public function test_posts_comment_answers(): void
    {
        $comment_answers_thresholds = config('gamification-thresholds.posts.active_answers');

        $post = $this->createPost();
        $comment = $this->createPostComment($this->user1, $post);
        $this->createPostCommentAnswer($this->user2, $comment);

        // none level
        $this->setActions($this->user2, [
            'active_answers' => $comment_answers_thresholds[0] - 2,
        ]);

        $this->assertNull($this->getUserLevels($this->user2));

        // 3-rd level
        $this->setActions($this->user3, [
            'active_answers' => $comment_answers_thresholds[2],
        ]);

        $this->createPostCommentAnswer($this->user3, $comment);

        $user_levels_3 = $this->getUserLevels($this->user3);
        $this->assertEquals(3, $user_levels_3['posts']['active_answers']);
    }

    public function test_posts_views(): void
    {
        $this->markTestSkipped('PHPUnit will skip this test method');
    }

    public function setActions($user_id, array $array)
    {
        return $this->client->collection('actions')
            ->where('user_id', $user_id)
            ->update(['posts' => $array], ['upsert' => true]);
    }
}
