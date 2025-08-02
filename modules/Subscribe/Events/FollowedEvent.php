<?php

namespace Modules\Subscribe\Events;

class FollowedEvent extends BaseEvent
{
    public $alias = 'notification-subscribe-followed';

    public $title = [
        'en' => '%s followed you',
        'ru' => '%s подписался на вас',
    ];

    public $content = [
        'en' => '%s followed for your updates',
        'ru' => '%s подписался на ваши обновления',
    ];
}
