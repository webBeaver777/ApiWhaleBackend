<?php

namespace Modules\Subscribe\Events;

class FollowerUpdateSocialEvent extends BaseEvent
{
    public $alias = 'notification-subscribe-follower-update-social';

    public $title = [
        'en' => '%s change his social links',
        'ru' => '%s изменил свои социальные ссылки',
    ];

    public $content = [
        'en' => '%s change his social links',
        'ru' => '%s изменил свои социальные ссылки',
    ];
}
