<?php

namespace Tests\Feature\Publication;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Publication\Models\Publication;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PublicationLevelsTest extends TestCase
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

    /**
     * @throws \Exception
     */
    public function test_publication_active_likes(): void
    {
        $active_likes_thresholds = config('gamification-thresholds.publications.active_likes');

        $publication = $this->createPublication($this->user1);

        // none level
        $this->setActions($this->user2, [
            'active_likes' => $active_likes_thresholds[0] - 2,
        ]);

        $this->authUserId($this->user2)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        $this->assertNull($this->getUserLevels($this->user2));

        // 1-st level
        $publication1 = $this->createPublication($this->user3);

        $this->setActions($this->user2, [
            'active_likes' => $active_likes_thresholds[0],
        ]);

        $this->authUserId($this->user2)
            ->post('/api/v1/publications/'.$publication1->id.'/like')
            ->assertStatus(200);

        $user_levels_2 = $this->getUserLevels($this->user2);
        $this->assertEquals(1, $user_levels_2['publications']['active_likes']);

        // 4-st level
        $publication2 = $this->createPublication($this->user4);

        $this->setActions($this->user2, [
            'active_likes' => $active_likes_thresholds[3],
        ]);

        $this->authUserId($this->user2)
            ->post('/api/v1/publications/'.$publication2->id.'/like')
            ->assertStatus(200);

        $user_levels_2 = $this->getUserLevels($this->user2);
        $this->assertEquals(4, $user_levels_2['publications']['active_likes']);
    }

    /**
     * @throws \Exception
     */
    public function test_publication_passive_likes(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        $passive_likes_thresholds = config('gamification-thresholds.publications.passive_likes');

        // create publication
        $publication = $this->createPublication($this->user1);

        // none level
        $this->setActions($this->user1, [
            'passive_likes' => $passive_likes_thresholds[0] - 2,
        ]);

        $this->authUserId(400)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        $this->assertNull($this->getUserLevels($this->user1));

        // 1-st level
        $this->setActions($this->user1, [
            'passive_likes' => $passive_likes_thresholds[0],
        ]);

        $this->authUserId($this->user2)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(1, $user_levels_1['publications']['passive_likes']);

        // 2-st level
        $this->setActions($this->user1, [
            'passive_likes' => $passive_likes_thresholds[1],
        ]);

        $this->authUserId($this->user3)
            ->post('/api/v1/publications/'.$publication->id.'/like')
            ->assertStatus(200);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(2, $user_levels_1['publications']['passive_likes']);
    }

    public function test_publication_passive_comments(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        $passive_comments_thresholds = config('gamification-thresholds.publications.passive_comments');

        // create publication
        $publication = $this->createPublication($this->user1);

        // none level
        $this->setActions($this->user1, [
            'passive_comments' => $passive_comments_thresholds[0] - 2,
        ]);

        $this->createPublicationComment($this->user2, $publication);

        $this->assertNull($this->getUserLevels($this->user1));

        // 1-st level
        $this->setActions($this->user1, [
            'passive_comments' => $passive_comments_thresholds[0],
        ]);

        $this->createPublicationComment($this->user2, $publication);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(1, $user_levels_1['publications']['passive_comments']);

        // 5-th level
        $this->setActions($this->user1, [
            'passive_comments' => $passive_comments_thresholds[4],
        ]);

        $this->createPublicationComment($this->user2, $publication);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(5, $user_levels_1['publications']['passive_comments']);
    }

    public function test_publication_passive_comment_answers(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        $passive_comment_answers_thresholds = config('gamification-thresholds.publications.passive_comment_answers');

        // create publication
        $publication = $this->createPublication($this->user1);
        $comment = $this->createPublicationComment($this->user2, $publication);
        $this->createPublicationCommentAnswer($this->user3, $comment);

        // none level
        $this->setActions($this->user2, [
            'passive_comment_answers' => $passive_comment_answers_thresholds[0] - 2,
        ]);

        $this->assertNull($this->getUserLevels($this->user2));

        // 3-rd level
        $this->setActions($this->user2, [
            'passive_comment_answers' => $passive_comment_answers_thresholds[2],
        ]);

        $this->createPublicationCommentAnswer($this->user3, $comment);

        $user_levels_2 = $this->getUserLevels($this->user2);
        $this->assertEquals(3, $user_levels_2['publications']['passive_comment_answers']);
    }

    public function test_publication_passive_views(): void
    {
        $passive_views_thresholds = config('gamification-thresholds.publications.passive_views');

        // create publication
        $publication = $this->createPublication($this->user1);

        // none level
        $this->setActions($this->user1, [
            'passive_views' => $passive_views_thresholds[0] - 2,
        ]);

        $this->authUserId($this->user2)
            ->get('/api/v1/publications-user/'.$this->user1)
            ->assertStatus(200);

        $this->assertNull($this->getUserLevels($this->user1));

        // 4-th level
        $this->setActions($this->user1, [
            'passive_views' => $passive_views_thresholds[3],
        ]);

        $this->authUserId($this->user2)
            ->get('/api/v1/publications-user/'.$this->user1)
            ->assertStatus(200);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(4, $user_levels_1['publications']['passive_views']);
    }

    public function test_publication_active_views(): void
    {
        $this->markTestSkipped('PHPUnit will skip this test method');
    }

    public function test_publication_passive_link_views(): void
    {
        $this->markTestSkipped('PHPUnit will skip this test method');
    }

    public function setActions($user_id, array $array)
    {
        return $this->client->collection('actions')
            ->where('user_id', $user_id)
            ->update(['publications' => $array], ['upsert' => true]);
    }
}
