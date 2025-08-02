<?php

declare(strict_types=1);

namespace Modules\Variable\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(DatabaseServiceProvider::class);
    }
}
