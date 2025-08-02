<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static to(\Illuminate\Support\Collection $users)
 */
class Notification extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'notification.facade';
    }
}
