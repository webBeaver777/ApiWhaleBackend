<?php

namespace Modules\Subscribe\Events;

class BaseEvent
{
    public $payload;

    public string $type = 'followings';

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }
}
