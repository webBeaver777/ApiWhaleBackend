<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Providers;

use Modules\Core\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * {@inheritDoc}
     */
    protected function getProvidersDirectory(): string
    {
        return __DIR__;
    }
}
