<?php

declare(strict_types=1);

namespace Modules\TextTestimonial\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\TextTestimonial\Models\TestimonialText;
use Modules\TextTestimonial\Observers\TestimonialTextObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        TestimonialText::observe(TestimonialTextObserver::class);
    }
}
