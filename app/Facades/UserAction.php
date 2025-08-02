<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static make(string $string)
 */
class UserAction extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'user.action';
    }
}
