<?php

namespace Modules\Publication\Events;

class CommentCreatedEvent extends BaseEvent
{
    public string $alias = 'notification-publication-comment-created';

    public $title = [
        'en' => '%s commented on your post',
        'ru' => '%s прокомментировал(а) вашу публикацию',
    ];

    public $content = [
        'en' => '%s commented on your post',
        'ru' => '%s оставил(а) комментарий к вашей публикации',
    ];
}
