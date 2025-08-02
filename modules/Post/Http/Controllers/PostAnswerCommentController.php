<?php

declare(strict_types=1);

namespace Modules\Post\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Post\DTO\CreateAnswerCommentDTO;
use Modules\Post\DTO\UpdateAnswerCommentDTO;
use Modules\Post\Http\Requests\AnswerCommentRequest;
use Modules\Post\Http\Requests\IndexAnswerCommentRequest;
use Modules\Post\Http\Resources\PostAnswerCommentResource;
use Modules\Post\Http\Resources\PostAnswerCommentResourceCollection;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;
use Modules\Post\Repositories\PostAnswerCommentRepository;
use Modules\Post\Services\PostAnswerCommentService;
use OpenApi\Attributes as OA;

class PostAnswerCommentController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly PostAnswerCommentRepository $repository,
        private readonly PostAnswerCommentService $service
    ) {}

    #[OA\Get(path: '/api/v1/post/answer-comments/{comment-id}', tags: ['Post answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Parameters\Query\Limit]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('PostAnswerCommentCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function list(PostComment $comment, IndexAnswerCommentRequest $request): JsonResponse
    {
        $data = $this->repository->list($comment, $request->limit ?? 5);

        return PostAnswerCommentResourceCollection::make($data)->toResponse($request);
    }

    #[OA\Post(path: '/api/v1/post/answer-comments/{comment-id}/create', tags: ['Post answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OA\RequestBody(
        description: 'Content',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'content',
                    type: 'string',
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Success('PostAnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function create(PostComment $comment, AnswerCommentRequest $request)
    {
        $dto = new CreateAnswerCommentDTO($request);

        $instance = $this->service->create($comment, $dto);

        return PostAnswerCommentResource::make($instance);
    }

    #[OA\Post(path: '/api/v1/post/answer-comments/edit/{id}', tags: ['Post answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OA\RequestBody(
        description: 'Content',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'content',
                    type: 'string',
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Success('PostAnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function edit(PostAnswerComment $answer, AnswerCommentRequest $request): PostAnswerCommentResource
    {
        // check if my answer
        $this->authorize('canUse', [PostAnswerComment::class, $answer->user_id]);

        $dto = new UpdateAnswerCommentDTO($request);

        $answerComment = $this->service->update($answer, $dto);

        return PostAnswerCommentResource::make($answerComment);
    }

    /**
     * Delete a comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Delete(path: '/api/v1/post/answer-comments/delete/{id}', tags: ['Post answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PostAnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function delete(PostAnswerComment $answer): array
    {
        // check if my answer
        $this->authorize('canUse', [PostAnswerComment::class, $answer->user_id]);

        $this->service->delete($answer);

        return [
            'data' => 'Comment deleted successfully!',
        ];
    }
}
