<?php

declare(strict_types=1);

namespace Modules\Home\Http\Controllers;

use App\Facades\UserAction;
use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Home\Http\Resources\DashboardsPublicResource;
use Modules\Home\Http\Resources\ProfilePublicResource;
use Modules\Home\Http\Resources\PublicationsPublicResource;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Publication\Http\Resources\PublicationResourceCollection;
use Modules\Publication\Repositories\PublicationRepository;
use Modules\Subscribe\Services\SubscribeService;
use Modules\User\Models\User;
use OpenApi\Attributes as OA;

class HomeController extends BaseController
{
    private $dashboards = [
        'tactile',
        'nft',
        'uniteverse',
    ];

    public function __construct(
        private readonly SubscribeService $service,
        private readonly PublicationRepository $publications,
    ) {}

    #[OA\Get(path: '/api/v1/public/profile/{name}', tags: ['Unauth profile'])]
    #[OpenApi\Parameters\Path\Name]
    #[OpenApi\Responses\Success('Follow')]
    public function profile(Request $request, $name)
    {
        $user = User::getByName($name);

        if ($user->isPublic()) {
            return $this->getProfile($user);
        } else {
            return $this->notAllowed();
        }
    }

    #[OA\Get(path: '/api/v1/public/dashboards/{name}', tags: ['Unauth profile'])]
    #[OpenApi\Parameters\Path\Name]
    #[OpenApi\Responses\Success('Follow')]
    public function dashboards(Request $request, $name)
    {
        $user = User::getByName($name);

        if (! $user->isPublic()) {
            return $this->notAllowed();
        }

        $dashboards_data = $this->getDashboards($user);

        $array = [];
        foreach ($this->dashboards as $item) {
            if (
                (isset($user->settings->privacy[$item]) && $user->settings->privacy[$item] === 0)
                // show if privacy not set
                || empty($user->settings->privacy[$item])
            ) {
                $array[$item] = $dashboards_data[$item] ?? null;
            }
        }

        if ($array) {
            return DashboardsPublicResource::make($array);
        } else {
            return $this->notAllowed(200);
        }
    }

    #[OA\Get(path: '/api/v1/public/publications/{name}', tags: ['Unauth profile'])]
    #[OpenApi\Parameters\Path\Name]
    #[OpenApi\Responses\Success('Follow')]
    public function publications(Request $request, $name)
    {
        $user = User::getByName($name);

        if (! $user->isPublic()) {
            return $this->notAllowed();
        }

        return PublicationsPublicResource::make($this->getPublications($user));
    }

    public function getProfile($user)
    {
        return ProfilePublicResource::make($user)
            ->injectService($this->service);
    }

    public function getDashboards($user)
    {
        return $user->settings->dashboards;
    }

    public function getPublications($user): array
    {
        $publicationsList = $this->publications
            ->getPublicationsWithUser($user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        $allow_likes = false;

        if (
            (isset($user->settings->privacy['likes']) && $user->settings->privacy['likes'] === 0)
            // show if privacy not set
            || empty($user->settings->privacy['likes'])
        ) {
            $allow_likes = true;
        }

        if ($allow_likes) {
            $publicationsLiked = $this->publications->getLikedPublications($user->id, 5);
        }

        $result['posts'] = PublicationResourceCollection::make($publicationsList);

        if (isset($publicationsLiked)) {
            $result['liked'] = PublicationResourceCollection::make($publicationsLiked);
        }

        return $result;
    }

    #[OA\Post(path: '/api/v1/public/dashboards/{name}', tags: ['Unauth profile'])]
    #[OpenApi\Parameters\Path\Name]
    #[OA\RequestBody(
        description: 'Content',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'tactile',
                    type: 'array',
                    items: new OA\Items,
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Success('Follow')]
    public function update(Request $request, $name)
    {
        $user = User::getByName($name);

        UserAction::make('profile.active_share')
            ->user($user)
            ->execute();

        return $user->settings()->updateOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'dashboards' => $request->input(),
            ]
        );
    }

    private function notAllowed(int $code = 403): JsonResponse
    {
        return response()->json([
            'message' => 'User has hidden this data',
        ], $code);
    }
}
