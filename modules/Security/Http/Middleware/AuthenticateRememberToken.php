<?php

declare(strict_types=1);

namespace Modules\Security\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;

class AuthenticateRememberToken
{
    /**
     * Handle an incoming request.
     *
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next, bool $required = true)
    {
        $token = $request->bearerToken();

        if (! $token || $token === 'null') {
            if ($required) {
                throw new AuthenticationException;
            } else {
                return $next($request);
            }
        }

        /** @var User $user */
        $user = User::query()
            ->where('remember_token', '=', $token)
            ->first();

        if (is_null($user)) {
            if ($required) {
                throw new AuthenticationException;
            }

            return $next($request);
        }

        $is_banned = DB::table('ban_user')
            ->whereUserId($user->id)->exists();

        if ($is_banned) {
            return response()->json([
                'message' => 'Occurred An unexpected error! Try again later!',
            ], 403);
        }

        auth()->login($user);

        return $next($request);
    }
}
