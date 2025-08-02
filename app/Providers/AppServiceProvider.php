<?php

namespace App\Providers;

use App\Repositories\MongoRepository;
use App\Repositories\MongoRepositoryInterface;
use App\Support\Notifications\NotificationManager;
use App\Support\Searchable\SearchManager;
use App\Support\UserAction\UserActionManager;
use App\Support\Websockets\WebsocketsManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //        if ($this->app->environment('local')) {
        //            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        //            $this->app->register(TelescopeServiceProvider::class);
        //        }

        $this->app->bind('search.facade', function () {
            return new SearchManager;
        });

        $this->app->bind('websockets.event', function () {
            return new WebsocketsManager;
        });

        $this->app->bind('user.action', function () {
            return new UserActionManager;
        });

        $this->app->singleton(
            MongoRepositoryInterface::class,
            fn () => new MongoRepository(DB::connection('mongodb'))
        );

        $this->app->bind('notification.facade', function () {
            return new NotificationManager;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! defined('CURL_SSLVERSION_TLSv1_2')) {
            define('CURL_SSLVERSION_TLSv1_2', 6);
        }

        if ($this->app->environment('local') && request()->header('x-forwarded-proto') == 'https') {
            URL::forceScheme('https');
        }
    }
}
