<?php

namespace Tests\Feature\TextTestimonial;

trait TextTestimonialTrait
{
    public function createTextTestimonial($user_id)
    {
        return $this->authUserId($user_id)
            ->post('api/v1/testimonials', [
                'user_id' => $user_id,
                'wallet_address' => '21d66a15-ce66-4bc6-86dd-6ddd6f229614',
                'estimation' => 'All the best )',
                'description' => 'Description text testimonial',
            ])
            ->assertStatus(201);
    }
}
