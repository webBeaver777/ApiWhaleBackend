<?php

namespace Modules\Profile\Tests\ProfileController;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Profile\Tests\ProfileBase;
use Modules\User\Models\User;

class SetProfileTest extends ProfileBase
{
    /**
     * Test setProfile auth check.
     */
    public function test_set_profile_unauth_is_401()
    {
        $this
            ->post('/api/v1/profile')
            ->assertStatus(401);
    }

    /**
     * Test setProfile nickname.
     */
    public function test_set_profile_empty_is_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/profile')
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'nickname',
                    'bio',
                    'social_links',
                ],
            ]);
    }

    /**
     * Test setProfile nickname.
     */
    public function test_set_profile_nickname_is_200()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'nickname' => 'TestNickname',
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 400,
                    'nickname' => 'TestNickname',
                ],
            ]);
    }

    /**
     * Test setProfile bio.
     */
    public function test_set_profile_bio_is_200()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'bio' => 'This is test bio',
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 400,
                    'bio' => 'This is test bio',
                ],
            ]);
    }

    /**
     * Test setProfile social_links.
     */
    public function test_set_profile_social_links_is_200()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'social_links' => '{"youtube": "youtube/link", "discord": "discord/link"}',
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 400,
                    'social' => [
                        'links' => [
                            'youtube' => 'youtube/link',
                            'discord' => 'discord/link',
                        ],
                    ],
                ],
            ]);
    }

    /**
     * Test setProfile avatar.
     */
    public function test_set_profile_avatar_is_200()
    {
        $user = User::find(400);

        $avatar_path = $user->avatar_path;

        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'file' => UploadedFile::fake()->image('avatar.jpg'),
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 400,
                ],
            ]);

        $avatar_path = $user->refresh()->avatar_path;

        // delete from storage
        Storage::disk('do')->delete($avatar_path);

        $this->assertNotNull($avatar_path);
    }

    /**
     * Test setProfile avatar.
     */
    public function test_set_profile_cover_is_200()
    {
        $user = User::find(400);

        $cover_path = $user->cover_path;

        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'cover' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 400,
                ],
            ]);

        $cover_path = $user->refresh()->cover_path;

        // delete from storage
        Storage::disk('do')->delete($cover_path);

        $this->assertNotNull($cover_path);
    }

    /**
     * Test setProfile avatar.
     */
    public function test_error_set_profile_avatar_pdf_200()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/profile', [
                'file' => UploadedFile::fake()->image('avatar.bmp'),
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors',
            ]);
    }
}
