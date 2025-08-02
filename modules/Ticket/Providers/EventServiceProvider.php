<?php

declare(strict_types=1);

namespace Modules\Ticket\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Observers\TicketObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Ticket::observe(TicketObserver::class);
    }
}
