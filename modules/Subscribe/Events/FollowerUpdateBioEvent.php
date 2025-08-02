<?php

namespace Modules\Subscribe\Events;

class FollowerUpdateBioEvent extends BaseEvent
{
    public $alias = 'notification-subscribe-follower-update-bio';

    public $title = [
        'en' => '%s change his bio',
        'ru' => '%s изменил свое био',
    ];

    public $content = [
        'en' => '%s change his bio',
        'ru' => '%s изменил свое био',
    ];
}
