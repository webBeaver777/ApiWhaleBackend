<?php

namespace Modules\TestimonialVideo\Tests\TestimonialVideoController;

use Modules\TestimonialVideo\Tests\TestimonialVideoBase;

class GetTestimonialVideoTest extends TestimonialVideoBase
{
    public function test_response_for_route_video_testimonial_is_video_testimonial_index(): void
    {
        $this->get('/api/v1/video-testimonials')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'person_name',
                        'rating',
                        'video_link',
                        'priority',
                        'image_desktop',
                        'image_mobile',
                        'created_at',
                    ],
                ],
            ]);
    }
}
