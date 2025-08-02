<?php

namespace Modules\Subscribe\Events;

class UnblockedEvent extends BaseEvent
{
    public string $alias = 'notification-messenger-unblocked';
}
