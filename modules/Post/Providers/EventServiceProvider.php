<?php

declare(strict_types=1);

namespace Modules\Post\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;
use Modules\Post\Observers\PostAnswerCommentObserver;
use Modules\Post\Observers\PostCommentObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        PostComment::observe(PostCommentObserver::class);
        PostAnswerComment::observe(PostAnswerCommentObserver::class);
    }
}
