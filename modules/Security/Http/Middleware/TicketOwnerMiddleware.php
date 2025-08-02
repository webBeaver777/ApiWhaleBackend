<?php

declare(strict_types=1);

namespace Modules\Security\Http\Middleware;

use App\Http\Resources\UnAuthResource;
use Closure;
use Illuminate\Http\Request;

class TicketOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->id() == $request->route('ticket')->user_id) {
            return $next($request);
        }

        return UnAuthResource::make(1);
    }
}
