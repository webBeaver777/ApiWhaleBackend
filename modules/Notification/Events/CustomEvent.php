<?php

namespace Modules\Notification\Events;

use Modules\Subscribe\Events\BaseEvent;

class CustomEvent extends BaseEvent
{
    public string $type = 'api';

    public string $alias = 'notification-api';

    public array $title = [];

    public array $content = [];
}
