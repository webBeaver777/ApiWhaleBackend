<?php

namespace Modules\Publication\Events;

class PublicationLikedEvent extends BaseEvent
{
    public string $alias = 'notification-publication-liked';

    public $title = [
        'en' => '%s liked your publication',
        'ru' => '%s понравилась ваша публикация',
    ];

    public $content = [
        'en' => '%s liked your publication',
        'ru' => '%s понравилась ваша публикация',
    ];
}
