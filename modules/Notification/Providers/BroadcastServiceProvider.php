<?php

declare(strict_types=1);

namespace Modules\Notification\Providers;

use Modules\Core\Providers\BroadcastServiceProvider as ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * {@inheritDoc}
     */
    protected function getProvidersDirectory(): string
    {
        return __DIR__;
    }
}
