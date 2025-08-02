<?php

namespace Modules\Post\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Post\Http\Resources\PostCommentResourceCollection;
use Modules\Post\Http\Resources\PostCommentResourse;
use Modules\Post\Services\PostCommentService;
use OpenApi\Attributes as OA;

class PostCommentController extends BaseController
{
    private PostCommentService $service;

    public function __construct(PostCommentService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: '/api/v1/post-comments/', tags: ['Post comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PostCommentCollection')]
    #[OpenApi\Parameters\Query\Str('post_id')]
    #[OpenApi\Parameters\Query\PerPage]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Unauthorized]
    public function index(Request $request)
    {
        return PostCommentResourceCollection::collection($this->service->index($request));
    }

    #[OA\Post(path: '/api/v1/post-comments/', tags: ['Post comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PostCommentCollection')]
    #[OpenApi\Parameters\Query\Id('post_id', )]
    #[OpenApi\Parameters\Query\Str('content')]
    #[OpenApi\Responses\Unauthorized]
    public function store(Request $request)
    {
        return PostCommentResourse::make($this->service->store($request));
    }

    #[OA\Put(path: '/api/v1/post-comments/', tags: ['Post comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PostCommentCollection')]
    #[OA\RequestBody(
        description: 'Content',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'comment_id',
                    type: 'int',
                ),
                new OA\Property(
                    property: 'content',
                    type: 'string',
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Unauthorized]
    public function update(Request $request)
    {
        return PostCommentResourse::make($this->service->update($request));
    }

    #[OA\Delete(path: '/api/v1/post-comments/{id}', tags: ['Post comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PostCommentCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function destroy(int $comment_id): JsonResponse
    {
        return $this->service->destroy($comment_id);
    }
}
