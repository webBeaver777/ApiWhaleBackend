<?php

namespace Modules\Publication\Events;

class BaseEvent
{
    public $payload;

    public string $type = 'publications';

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
