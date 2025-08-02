<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Validation\ValidationException;

class ExternalClientResponse
{
    private string $localhost = '127.0.0.1';

    /**
     * @throws ValidationException
     */
    public function handle($request, Closure $next)
    {
        $ipList = $this->getIpList();

        // allow from localhost in stage, local
        if (
            $request->ip() === $this->localhost
            && ! app()->environment('production')
        ) {
            return $next($request);
        }

        if (
            $request->header('user-agent') === env('EXTERNAL_USER_AGENT')
            && in_array($request->ip(), array_filter($ipList), true)
        ) {
            return $next($request);
        }

        throw ValidationException::withMessages([
            'message' => 'This action is unauthorized',
        ]);
    }

    private function getIpList(): array
    {
        $ipenv = env('EXTERNAL_CLIENT_IP_LIST') ?? '';

        return array_map('trim', explode(',', $ipenv));
    }
}
