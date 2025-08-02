<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\User\Http\Requests\UserAvatarStoreRequest;
use Modules\User\Http\Resources\UserAvatarResource;
use Modules\User\Models\User;
use Modules\User\Repositories\UserAvatarRepository;
use OpenApi\Attributes as OA;

class UserAvatarController extends BaseController
{
    /**
     * User avatars repository.
     */
    private UserAvatarRepository $avatars;

    /**
     * Constructor.
     */
    public function __construct(UserAvatarRepository $avatars)
    {
        $this->avatars = $avatars;
    }

    /**
     * Save a user avatar.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/users/{id}/avatar', tags: ['User avatar'])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('UserAvatar')]
    #[OpenApi\Responses\Unprocessable]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function store(UserAvatarStoreRequest $request, User $user): UserAvatarResource
    {
        $this->authorize('update', $user);

        $this->avatars->deleteByUser($user);

        $file = $request->file('file');

        $path = $this->avatars->saveByUser($file, $user);

        if (! $path) {
            abort(500, 'Avatar is not saved to the storage');
        }

        $saved = $user->update(['avatar' => $path.'?'.Str::random(5)]);

        if (! $saved) {
            abort(500, 'Avatar is not saved to the database');
        }

        return new UserAvatarResource($user->avatar);
    }

    /**
     * Delete a user avatar.
     *
     * @throws AuthorizationException
     */
    #[OA\Delete(path: '/api/v1/users/{id}/avatar', tags: ['User avatar'])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\NotFound]
    #[OpenApi\Responses\NotContent]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function destroy(User $user): UserAvatarResource
    {
        $this->authorize('update', $user);

        if (! $user->avatar) {
            abort(404, 'Avatar is not defined');
        }

        $deleted = $this->avatars->delete($user->avatar);

        if (! $deleted) {
            abort(500, 'Avatar is not deleted from the storage');
        }

        $deleted = $user->update(['avatar' => null]);

        if (! $deleted) {
            abort(500, 'Avatar is not deleted from the database');
        }

        return new UserAvatarResource(null, 204);
    }
}
