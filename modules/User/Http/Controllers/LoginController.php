<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Validation\ValidationException;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\User\Http\Requests\LoginRequest;
use Modules\User\Http\Resources\LoginResource;
use Modules\User\Services\AuthService;
use OpenApi\Attributes as OA;

class LoginController extends BaseController
{
    public function __construct(
        private AuthService $service
    ) {}

    #[OA\Post(path: '/admin/login', tags: ['Admin'])]
    #[OA\RequestBody(
        description: 'Request object containing user ID and avatar file',
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Success('Login')]
    public function login(LoginRequest $request)
    {
        $remember_token = $this->service->login($request->only([
            'email',
            'password',
        ]));

        if (empty($remember_token)) {
            throw ValidationException::withMessages(['credentials not accepted']);
        } else {
            return LoginResource::make($remember_token);
        }
    }
}
