<?php

declare(strict_types=1);

namespace Modules\Faq\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Modules\Faq\Models\FaqItem;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(DatabaseServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }
}
