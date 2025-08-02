<?php

namespace App\Http\Middleware;

use App\Http\Resources\UnAuthResource;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse|JsonResource
     */
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('stage') && is_null($request->bearerToken())) {
            return $this->authTestingUser($request, $next);
        }

        if ($request->bearerToken()) {

            if ($user = $this->getUser($request->bearerToken())) {

                $is_banned = DB::table('ban_user')
                    ->whereUserId($user->id)->exists();

                if ($is_banned) {
                    return response()->json([
                        'message' => 'Occurred An unexpected error! Try again later!',
                    ], 403);
                }

                Auth::login($user);

                return $next($request);
            }

            return UnAuthResource::make(1);
        }

        return UnAuthResource::make(1);
    }

    /**
     * Authorize testing user
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     */
    private function authTestingUser(Request $request, Closure $next)
    {
        $user = $this->getUser(env('TESTING_OPENAPI_TOKEN'));

        if ($user instanceof User) {
            Auth::login($user);

            return $next($request);
        } else {
            return response()->json([
                'error' => 'Testing OpenApi token is failed.',
            ], 403);
        }
    }

    /**
     * get user by token
     */
    private function getUser(?string $token)
    {
        if (empty($token)) {
            return null;
        }

        return User::where('remember_token', $token)->first();
    }
}
