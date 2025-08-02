<?php

declare(strict_types=1);

namespace Modules\Search\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
