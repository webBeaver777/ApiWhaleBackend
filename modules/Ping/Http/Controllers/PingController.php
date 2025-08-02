<?php

declare(strict_types=1);

namespace Modules\Ping\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class PingController extends BaseController
{
    #[OA\Get(path: '/api/v1/ping', description: 'Ping the GET method of API.', tags: ['Ping'])]
    #[OA\Post(path: '/api/v1/ping', description: 'Ping the POST method of API.', tags: ['Ping'])]
    #[OA\Put(path: '/api/v1/ping', description: 'Ping the PUT method of API.', tags: ['Ping'])]
    #[OA\Patch(path: '/api/v1/ping', description: 'Ping the PATCH method of API.', tags: ['Ping'])]
    #[OA\Delete(path: '/api/v1/ping', description: 'Ping the DELETE method of API.', tags: ['Ping'])]
    #[OA\Head(path: '/api/v1/ping', description: 'Ping the HEAD method of API.', tags: ['Ping'])]
    #[OpenApi\Responses\Success]
    public function __invoke(Request $request): JsonResponse
    {
        return new JsonResponse([
            'message' => 'Ok, it works',
            'method' => $request->method(),
        ]);
    }
}
