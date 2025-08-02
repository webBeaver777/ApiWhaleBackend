<?php

namespace Modules\Subscribe\Events;

class FollowerUpdateAvatarEvent extends BaseEvent
{
    public $alias = 'notification-subscribe-follower-update-avatar';

    public $title = [
        'en' => '%s updated his avatar',
        'ru' => '%s изменил свой аватар',
    ];

    public $content = [
        'en' => '%s updated his avatar',
        'ru' => '%s изменил свой аватар',
    ];
}
