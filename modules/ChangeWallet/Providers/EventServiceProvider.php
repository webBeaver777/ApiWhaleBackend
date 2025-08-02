<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\ChangeWallet\Events\ChangeWalletStatusEvent;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletStatus;
use Modules\ChangeWallet\Observers\ChangeWalletObserver;
use Modules\ChangeWallet\Observers\ChangeWalletStatusObserver;
use Modules\ChangeWallet\Observers\UserInnerBalanceObserver;
use Modules\ChangeWallet\Observers\UserVerificationObserver;
use Modules\Notification\Listeners\NotificationListener;
use Modules\User\Models\UserInnerBalance;
use Modules\User\Models\UserVerification;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        ChangeWalletStatusEvent::class => [
            NotificationListener::class,
        ],
    ];

    public function boot(): void
    {
        ChangeWallet::observe(ChangeWalletObserver::class);
        ChangeWalletStatus::observe(ChangeWalletStatusObserver::class);
        UserInnerBalance::observe(UserInnerBalanceObserver::class);
        UserVerification::observe(UserVerificationObserver::class);
    }
}
