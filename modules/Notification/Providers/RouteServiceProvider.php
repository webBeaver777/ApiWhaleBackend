<?php

declare(strict_types=1);

namespace Modules\Notification\Providers;

use Modules\Core\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Authentication middleware.
     */
    protected ?string $authentication = null;

    /**
     * {@inheritDoc}
     */
    protected function getProvidersDirectory(): string
    {
        return __DIR__;
    }
}
