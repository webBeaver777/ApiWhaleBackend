<?php

declare(strict_types=1);

namespace Modules\Subscribe\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Modules\Subscribe\Repositories\SubscribeMongoRepository;
use Modules\Subscribe\Repositories\SubscribeRepositoryInterface;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(EventServiceProvider::class);
        $this->app->register(DatabaseServiceProvider::class);

        //        $this->app->singleton(SubscribeRepositoryInterface::class, function ($app) {
        //            switch($app->make('config')->get('services.subscribe')) {
        //                case 'mongodb':
        //                    return new SubscribeMongoRepository( DB::connection('mongodb') );
        //                default:
        //                    throw new \RuntimeException("Unknown Subscribe Service");
        //            }
        //        });
    }
}
