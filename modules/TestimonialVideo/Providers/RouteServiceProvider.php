<?php

declare(strict_types=1);

namespace Modules\TestimonialVideo\Providers;

use Modules\Core\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Authentication middleware.
     */
    protected ?string $authentication = null;

    protected function getProvidersDirectory(): string
    {
        return __DIR__;
    }
}
