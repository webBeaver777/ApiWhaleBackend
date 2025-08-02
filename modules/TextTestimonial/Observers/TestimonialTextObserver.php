<?php

namespace Modules\TextTestimonial\Observers;

use App\Facades\UserAction;
use Modules\TextTestimonial\Models\TestimonialText;

class TestimonialTextObserver
{
    public function created(TestimonialText $testimonialText): void
    {
        UserAction::make('testimonial.store')
            ->entity($testimonialText)
            ->execute();
    }
}
