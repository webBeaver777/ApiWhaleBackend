<?php

namespace Modules\Publication\Events;

class AnswerCreatedEvent extends BaseEvent
{
    public string $alias = 'notification-publication-comment-answer-created';

    public $title = [
        'en' => '%s created answer',
        'ru' => '%s создал ответ',
    ];

    public $content = [
        'en' => '%s created answer for your publication comment',
        'ru' => '%s создал ответ на ваш комментарий к публикации',
    ];
}
