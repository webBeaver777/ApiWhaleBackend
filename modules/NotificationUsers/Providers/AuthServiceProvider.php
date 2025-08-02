<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Modules\Notification\Models\Notification;
use Modules\Notification\Models\NotificationStatus;
use Modules\Notification\Policies\NotificationPolicy;
use Modules\Notification\Policies\NotificationStatusPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Notification::class => NotificationPolicy::class,
        // NotificationStatus::class => NotificationStatusPolicy::class,
    ];
}
