<?php

namespace Tests\Feature\Profile;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Http\UploadedFile;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class ProfileActionsTest extends TestCase
{
    use DatabaseTruncation;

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

    public function test_profile_change_avatar()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/profile', [
                'file' => UploadedFile::fake()->image('avatar.jpg'),
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(1, $user_actions_1['profile']['active_change_avatar']);
    }

    public function test_profile_change_nickname()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/profile', [
                'nickname' => 'John Doe',
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(1, $user_actions_1['profile']['active_change_nickname']);
    }

    public function test_profile_change_social_links()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/profile', [
                'social_links' => '{"youtube": "youtube/link", "discord": "discord/link"}',
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(1, $user_actions_1['profile']['active_change_social']);
    }

    public function test_profile_change_bio()
    {
        $this->authUserId($this->user1)
            ->post('/api/v1/profile', [
                'bio' => 'This is my new bio',
            ])
            ->assertStatus(200);

        $user_actions_1 = $this->getUserActions($this->user1);

        $this->assertEquals(1, $user_actions_1['profile']['active_change_bio']);
    }
}
