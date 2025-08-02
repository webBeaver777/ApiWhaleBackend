<?php

declare(strict_types=1);

namespace Modules\Core\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

abstract class RouteServiceProvider extends ServiceProvider
{
    /**
     * Authentication middleware.
     */
    protected ?string $authentication = 'auth.remember_token';

    /**
     * Return a module providers directory.
     */
    abstract protected function getProvidersDirectory(): string;

    /**
     * Creates a routes map.
     */
    public function map(): void
    {
        // detect env
        // $middleware[] = 'detect.env';
        $middleware[] = 'api';

        // force json response
        $middleware[] = 'json.response';

        if ($this->authentication) {
            $middleware[] = $this->authentication;
        }

        Route::middleware($middleware)->group(function () {
            Route::prefix('api/v1')->group($this->getProvidersDirectory().'/../Http/Routes/api.php');
        });

        Route::middleware($middleware)->group(function () {

            $file_path = $this->getProvidersDirectory().'/../Http/Routes/admin.php';

            if (file_exists($file_path)) {
                Route::prefix('admin')->group($file_path);
            }
        });
    }
}
