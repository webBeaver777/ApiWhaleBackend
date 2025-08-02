<?php

namespace Modules\Subscribe\Events;

class BlockedEvent extends BaseEvent
{
    public string $alias = 'notification-messenger-blocked';
}
