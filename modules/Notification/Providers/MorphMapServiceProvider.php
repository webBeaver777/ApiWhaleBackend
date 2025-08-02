<?php

declare(strict_types=1);

namespace Modules\Notification\Providers;

use Modules\Core\Providers\MorphMapServiceProvider as ServiceProvider;
use Modules\Notification\Models\Notification;

class MorphMapServiceProvider extends ServiceProvider
{
    /**
     * Relation morph map.
     *
     * @var array<string, class-string>
     */
    protected array $map = [
        'notification' => Notification::class,
    ];
}
