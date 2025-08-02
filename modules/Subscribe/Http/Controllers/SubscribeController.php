<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Subscribe\Http\Requests\SubscribeActionRequest;
use Modules\Subscribe\Http\Requests\SubscribeRequest;
use Modules\Subscribe\Http\Resources\BlockResource;
use Modules\Subscribe\Http\Resources\FollowResource;
use Modules\Subscribe\Http\Resources\SubscribeCollectionResource;
use Modules\Subscribe\Services\SubscribeService;
use Modules\User\Models\User;
use OpenApi\Attributes as OA;

class SubscribeController extends BaseController
{
    public function __construct(
        private SubscribeService $service
    ) {}

    /**
     * Will follow me to user
     */
    #[OA\Post(path: '/api/v1/user/follow', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Responses\Success('Follow')]
    public function follow(SubscribeActionRequest $request): JsonResource
    {
        $this->service->follow($request->user_id);

        return new FollowResource($this->service->followingCount());
    }

    /**
     * Will unfollow me from user
     */
    #[OA\Post(path: '/api/v1/user/unfollow', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Responses\Success('Follow')]
    public function unfollow(SubscribeActionRequest $request): JsonResource
    {
        $this->service->unfollow($request->user_id);

        return new FollowResource($this->service->followingCount());
    }

    /**
     * Will unlink user from me
     */
    #[OA\Post(path: '/api/v1/user/unlink', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Responses\Success('Follow')]
    public function unlink(SubscribeActionRequest $request): JsonResource
    {
        $this->service->unlink($request->user_id);

        return new FollowResource($this->service->followersCount());
    }

    /**
     * Will block user from me
     */
    #[OA\Post(path: '/api/v1/user/block', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Responses\Success('Block')]
    public function block(SubscribeActionRequest $request): JsonResource
    {
        $this->service->block($request->user_id);

        return new BlockResource($this->service->blockCount());
    }

    /**
     * Will unblock user from me
     */
    #[OA\Post(path: '/api/v1/user/unblock', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id')]
    #[OpenApi\Responses\Success('Block')]
    public function unblock(SubscribeActionRequest $request): JsonResource
    {
        $this->service->unBlock($request->user_id);

        return new BlockResource($this->service->blockCount());
    }

    #[OA\Get(path: '/api/v1/user/following', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id', false)]
    #[OpenApi\Responses\Success('SubscribeCollection')]
    public function following(SubscribeRequest $request): JsonResource
    {
        return SubscribeCollectionResource::make($this->service->followingList($request->user_id));
    }

    #[OA\Get(path: '/api/v1/user/followers', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id', false)]
    #[OpenApi\Responses\Success('SubscribeCollection')]
    public function followers(SubscribeRequest $request): JsonResource
    {
        return SubscribeCollectionResource::make($this->service->followersList($request->user_id));
    }

    #[OA\Get(path: '/api/v1/user/getBlockers', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Id('user_id', false)]
    #[OpenApi\Responses\Success('SubscribeCollection')]
    public function getBlockers(SubscribeRequest $request)
    {
        $blockerList = $this->service->getBlockers();

        return SubscribeCollectionResource::make(User::whereIn('id', $blockerList['blockers'] ?? [])->paginate($request->get('limit') ?? 20, [
            'id',
            'name',
            'account',
            'avatar',
            'nickname',
        ]))->toResponse($request);
    }

    //    #[OA\Get(path: '/api/v1/user/block-status', tags: ['User'], security: [['bearerAuth' => []]])]
    //    #[OpenApi\Parameters\Query\Id('user_id', false)]
    //    #[OpenApi\Responses\Success('SubscribeCollection')]
    //    public function blockStatus(SubscribeRequest $request)
    //    {
    //        return $this->service->blockStatus($request->user_id);
    //    }
}
