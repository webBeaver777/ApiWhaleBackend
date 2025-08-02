<?php

namespace Modules\Subscribe\Events;

class FollowerUpdateNicknameEvent extends BaseEvent
{
    public $alias = 'notification-subscribe-follower-update-nickname';

    public $title = [
        'en' => '%s change his nickname',
        'ru' => '%s изменил свой никнейм',
    ];

    public $content = [
        'en' => '%s change his nickname',
        'ru' => '%s изменил свой никнейм',
    ];
}
