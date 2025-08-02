<?php

declare(strict_types=1);

namespace Modules\Profile\Http\Controllers;

use App\Facades\UserAction;
use App\Http\Controllers\Controller as BaseController;
use Modules\Core\Http\Resources\JsonResource;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Profile\Http\Requests\ProfileRequest;
use Modules\Profile\Http\Resources\ProfileResource;
use Modules\Profile\Services\ProfileService;
use Modules\Subscribe\Services\SubscribeService;
use Modules\User\Repositories\UserRepository;
use OpenApi\Attributes as OA;

class ProfileController extends BaseController
{
    private $permissions;

    /**
     * Constructor.
     */
    public function __construct(
        private UserRepository $user,
        private ProfileService $service,
        private SubscribeService $subscribe_service
    ) {}

    /**
     * Return a user profile.
     */
    #[OA\Get(path: '/api/v1/profile/{user_id}', tags: ['Profile'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\UserId]
    #[OpenApi\Responses\Unauthorized]
    public function getProfile($user_id = null): JsonResource
    {
        if (empty($user_id)) {
            $profile = auth()->user();
        } else {
            $profile = $this->user->getById((int) $user_id);

            if (empty($profile)) {
                return new JsonResource([
                    'status' => 'error',
                    'message' => 'User not found',
                ], 404);
            }

            UserAction::make('profile.passive_views')
                ->user($profile)
                ->execute();

            $this->permissions = $this->service->privacy(auth()->user(), $profile);
        }

        return ProfileResource::make($profile)
            ->injectService($this->subscribe_service)
            ->injectPermissions($this->permissions);
    }

    #[OA\Post(path: '/api/v1/profile', tags: ['Profile'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Request object containing user ID and avatar file',
        required: false,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'file',
                        type: 'file'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Parameters\Query\Str('bio')]
    #[OpenApi\Responses\Unauthorized]
    public function setProfile(ProfileRequest $request)
    {
        $user = auth()->user();

        if (empty($user)) {
            return new JsonResource([
                'status' => 'error',
                'message' => 'User not found',
            ], 404);
        }

        $profile = $this->service->update($request, $user);

        return ProfileResource::make($profile)
            ->injectService($this->subscribe_service);
    }
}
