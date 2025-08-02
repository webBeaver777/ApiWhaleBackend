<?php

declare(strict_types=1);

namespace Modules\Publication\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Publication\Events\AnswerCreatedEvent;
use Modules\Publication\Events\CommentCreatedEvent;
use Modules\Publication\Events\PublicationLikedEvent;
use Modules\Publication\Listeners\NotificationListener;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Models\PublicationConfig;
use Modules\Publication\Models\PublicationLike;
use Modules\Publication\Observers\AnswerCommentObserver;
use Modules\Publication\Observers\PublicationCommentObserver;
use Modules\Publication\Observers\PublicationConfigObserver;
use Modules\Publication\Observers\PublicationLikeObserver;
use Modules\Publication\Observers\PublicationObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        AnswerCreatedEvent::class => [
            NotificationListener::class,
        ],
        PublicationLikedEvent::class => [
            NotificationListener::class,
        ],
        CommentCreatedEvent::class => [
            NotificationListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        AnswerComment::observe(AnswerCommentObserver::class);
        PublicationComment::observe(PublicationCommentObserver::class);
        Publication::observe(PublicationObserver::class);
        PublicationLike::observe(PublicationLikeObserver::class);
        PublicationConfig::observe(PublicationConfigObserver::class);
    }
}
