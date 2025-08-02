<?php

namespace Modules\TextTestimonial\Tests\TextTestimonialController;

use Modules\TextTestimonial\Tests\TextTestimonialBase;

class GetTextTestimonialTest extends TextTestimonialBase
{
    public function test_response_for_route_text_testimonial_is_text_testimonial_index(): void
    {
        $this->get('/api/v1/testimonials')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'count',
                    'rating',
                    'reviews' => [
                        '*' => [
                            'id',
                            'ratingCount',
                            'text',
                            'created_at',
                            'author' => [
                                'id',
                                'name',
                                'account',
                                'avatar',
                                'nickname',
                            ],
                        ],
                    ],
                ],
            ]);
    }
}
