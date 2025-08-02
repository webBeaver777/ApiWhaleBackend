<?php

declare(strict_types=1);

namespace Modules\Terms\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(DatabaseServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }
}
