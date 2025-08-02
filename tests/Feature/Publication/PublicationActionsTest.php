<?php

namespace Tests\Feature\Publication;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Publication\Models\Publication;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PublicationActionsTest extends TestCase
{
    use DatabaseTruncation,
        PublicationTrait;

    private mixed $user1;

    private mixed $user2;

    private mixed $user3;

    private mixed $user4;

    private mixed $user5;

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

    public function test_publication_like_active_passive(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        // create publication
        $publication = $this->createPublication($this->user1);

        // 400 liked 401
        $this->authUserId(400)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        // 400 liked 401 (dislike)
        $this->authUserId(400)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        // 402 liked 401 (dislike)
        $this->authUserId($this->user2)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        $user_actions_creator = $this->getUserActions(400);
        $user_actions_1 = $this->getUserActions($this->user1);
        $user_actions_2 = $this->getUserActions($this->user2);

        $this->assertEquals(0, $user_actions_creator['publications']['active_likes']);
        $this->assertEquals(1, $user_actions_1['publications']['passive_likes']);
        $this->assertEquals(1, $user_actions_2['publications']['active_likes']);
    }

    public function test_publication_comment_passive(): void
    {
        $publication = $this->createPublication($this->user1);

        $comment1 = $this->createPublicationComment($this->user2, $publication);
        $comment2 = $this->createPublicationComment($this->user3, $publication);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(2, $user_actions_1['publications']['passive_comments']);
    }

    public function test_publication_comment_answer_passive()
    {
        $publication = $this->createPublication($this->user1);
        $comment = $this->createPublicationComment($this->user2, $publication);
        $commentAnswer1 = $this->createPublicationCommentAnswer($this->user3, $comment);
        $commentAnswer2 = $this->createPublicationCommentAnswer($this->user4, $comment);

        $user_actions_2 = $this->getUserActions($this->user2);

        $this->assertEquals(2, $user_actions_2['publications']['passive_comment_answers']);
    }

    public function test_publication_view_active_passive()
    {
        $publication = $this->createPublication($this->user1);

        $this->authUserId($this->user2)
            ->get('/api/v1/publications-user/'.$this->user1)
            ->assertStatus(200);

        $this->authUserId($this->user3)
            ->get('/api/v1/publications-user/'.$this->user1)
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);
        $user_actions_2 = $this->getUserActions($this->user2);
        $user_actions_3 = $this->getUserActions($this->user3);

        $this->assertEquals(2, $user_actions_1['publications']['passive_views']);
        $this->assertEquals(1, $user_actions_2['publications']['active_views']);
        $this->assertEquals(1, $user_actions_3['publications']['active_views']);
    }

    public function test_publication_view_link_passive()
    {
        $publication = $this->createPublication($this->user1);

        $this->authUserId($this->user2)
            ->get('/api/v1/publications/'.$publication->id)
            ->assertStatus(200);

        $this
            ->get('/api/v1/publications/'.$publication->id)
            ->assertStatus(200);

        $this
            ->get('/api/v1/publications/'.$publication->id)
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(3, $user_actions_1['publications']['passive_view_links']);
    }
}
