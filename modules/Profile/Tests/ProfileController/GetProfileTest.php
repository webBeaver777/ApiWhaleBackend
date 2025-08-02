<?php

namespace Modules\Profile\Tests\ProfileController;

use Modules\Profile\Tests\ProfileBase;

class GetProfileTest extends ProfileBase
{
    /**
     * Test getProfile auth.
     */
    public function test_get_profile_unauth_is_401()
    {
        $this
            ->get('/api/v1/profile')
            ->assertStatus(401);
    }

    /**
     * Test my profile.
     */
    public function test_get_profile_is_200()
    {
        $this
            ->authUserId(100)
            ->get('/api/v1/profile')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 100,
                ],
            ]);
    }

    /**
     * Test getProfile other.
     */
    public function test_get_profile_other_is_200()
    {
        $this
            ->authUserId(100)
            ->get('/api/v1/profile/401')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => 401,
                ],
            ]);
    }
}
