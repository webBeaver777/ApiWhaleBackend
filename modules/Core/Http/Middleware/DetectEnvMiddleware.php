<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectEnvMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('User-Agent') === 'MFApi/Testing') {
            config([
                'app.env' => 'testing',
                'database.default' => 'mysql_testing',
            ]);
        }

        return $next($request);
    }
}
