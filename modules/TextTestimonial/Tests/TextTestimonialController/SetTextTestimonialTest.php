<?php

namespace Modules\TextTestimonial\Tests\TextTestimonialController;

use Modules\TextTestimonial\Tests\TextTestimonialBase;
use Modules\User\Models\User;

class SetTextTestimonialTest extends TextTestimonialBase
{
    public function test_set_text_testimonial_unauth_is_401(): void
    {
        $this
            ->post('/api/v1/testimonials')
            ->assertStatus(401);
    }

    public function test_set_text_testimonial_empty_is_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/testimonials')
            ->assertStatus(422);
    }

    public function test_text_testimonial_can_be_stored(): void
    {
        $user = User::find(100);

        $data = [
            'estimation' => 5,
            'description' => 'Description',
            'user_id' => $user->id,
            'wallet_address' => $user->account,
            'name' => $user->name,
            'nickname' => $user->nickname,
            'avatar' => $user->avatar,
        ];

        $this->authUserId(100)->post('/api/v1/testimonials', $data)
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'ratingCount',
                    'text',
                    'created_at',
                ],
            ]);
    }
}
