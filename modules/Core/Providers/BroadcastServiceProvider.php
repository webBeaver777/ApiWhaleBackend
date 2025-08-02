<?php

declare(strict_types=1);

namespace Modules\Core\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

abstract class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Return a module providers directory.
     */
    abstract protected function getProvidersDirectory(): string;

    /**
     * Creates a routes map.
     */
    public function map(): void
    {
        require $this->getProvidersDirectory().'/../Http/Routes/channels.php';
    }
}
