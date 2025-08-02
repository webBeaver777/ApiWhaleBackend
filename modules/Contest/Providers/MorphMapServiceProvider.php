<?php

declare(strict_types=1);

namespace Modules\Contest\Providers;

use Modules\Contest\Models\Contest;
use Modules\Core\Providers\MorphMapServiceProvider as ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    /**
     * Relation morph map.
     *
     * @var array<string, class-string>
     */
    protected array $map = [
        'contest' => Contest::class,
    ];
}
