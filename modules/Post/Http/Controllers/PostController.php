<?php

declare(strict_types=1);

namespace Modules\Post\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Post\Http\Requests\IndexRequest;
use Modules\Post\Http\Requests\ShowRequest;
use Modules\Post\Http\Resources\HomePostsResource;
use Modules\Post\Http\Resources\LikeResource;
use Modules\Post\Http\Resources\PostCategoryResourceCollection;
use Modules\Post\Http\Resources\PostResource;
use Modules\Post\Http\Resources\PostResourceCollection;
use Modules\Post\Http\Resources\PostsResource;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostCategory;
use Modules\Post\Repositories\PostRepository;
use Modules\Post\Services\PostService;
use OpenApi\Attributes as OA;

class PostController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private PostRepository $posts,
        private PostService $service
    ) {}

    /**
     * Return a listing of the posts.
     */
    #[OA\Get(path: '/api/v1/posts', tags: ['Post'])]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Parameters\Query\ListIds('category_ids')]
    #[OpenApi\Parameters\Query\Str('category_topic')]
    #[OpenApi\Responses\Success('PostCollection')]
    public function index(IndexRequest $request): JsonResponse
    {
        return (new PostsResource($this->posts))->toResponse($request);
    }

    /**
     * Return a post entity.
     */
    #[OA\Get(path: '/api/v1/posts/{id}', tags: ['Post'])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PostCollection')]
    public function show(ShowRequest $request, Post $post): JsonResponse
    {
        // increment views
        $this->service->incrementViews($post);

        return (new PostResource($post))->toResponse($request);
    }

    /**
     * Like / Dislike endpoint.
     */
    #[OA\Post(path: '/api/v1/posts/{post}/like', tags: ['Post'])]
    #[OpenApi\Responses\Success('PostCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function like(Post $post)
    {
        return (new LikeResource($post))->additional([
            'data' => [
                'my_like' => $this->service->manageLikes($post),
            ],
        ]);
    }

    /**
     * Return second level categories.
     */
    #[OA\Get(path: '/api/v1/filtration/posts', tags: ['Post'])]
    #[OpenApi\Responses\Success('PostCollection')]
    public function filtration()
    {
        return Cache::remember('filtration.posts', 300,
            fn () => new PostCategoryResourceCollection(PostCategory::all())
        );
    }

    #[OA\Get(path: '/api/v1/home/posts', tags: ['Post'])]
    #[OpenApi\Responses\Success('PostCollection')]
    public function homePosts()
    {
        return Cache::remember('home.posts', 300,
            fn () => new HomePostsResource($this->posts->getHomePosts())
        );
    }

    #[OA\Get(path: '/api/v1/landing/posts', tags: ['Post'])]
    #[OpenApi\Responses\Success('PostCollection')]
    public function landingPosts()
    {
        $posts = Cache::remember('landingPosts', 1800, function () {
            return $this->posts
                ->getLanding()
                ->get();
        });

        return [
            'data' => new PostResourceCollection($posts),
        ];
    }
}
