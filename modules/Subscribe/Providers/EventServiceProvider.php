<?php

declare(strict_types=1);

namespace Modules\Subscribe\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Subscribe\Events\BlockedEvent;
use Modules\Subscribe\Events\FollowedEvent;
use Modules\Subscribe\Events\FollowerUpdateAvatarEvent;
use Modules\Subscribe\Events\FollowerUpdateBioEvent;
use Modules\Subscribe\Events\FollowerUpdateNicknameEvent;
use Modules\Subscribe\Events\FollowerUpdateSocialEvent;
use Modules\Subscribe\Events\UnblockedEvent;
use Modules\Subscribe\Events\UnfollowedEvent;
use Modules\Subscribe\Events\UnlinkEvent;
use Modules\Subscribe\Listeners\NotificationListener;
use Modules\Subscribe\Listeners\WebsocketListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [

        FollowedEvent::class => [
            NotificationListener::class,
        ],

        BlockedEvent::class => [
            WebsocketListener::class,
        ],

        FollowerUpdateNicknameEvent::class => [
            NotificationListener::class,
        ],

        FollowerUpdateBioEvent::class => [
            NotificationListener::class,
        ],

        FollowerUpdateSocialEvent::class => [
            NotificationListener::class,
        ],

        FollowerUpdateAvatarEvent::class => [
            NotificationListener::class,
        ],

        UnfollowedEvent::class => [
            WebsocketListener::class,
        ],

        UnblockedEvent::class => [
            WebsocketListener::class,
        ],

        UnlinkEvent::class => [
            WebsocketListener::class,
        ],
    ];
}
