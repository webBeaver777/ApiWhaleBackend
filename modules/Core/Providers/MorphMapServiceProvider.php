<?php

declare(strict_types=1);

namespace Modules\Core\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    /**
     * Relation morph map.
     *
     * @var array<string, class-string>
     */
    protected array $map = [];

    /**
     * Return relation morph map.
     *
     * @return array<string, class-string>
     */
    protected function getMap(): array
    {
        return $this->map;
    }

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Relation::morphMap($this->getMap());
    }
}
