<?php

namespace Modules\Publication\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Publication\DTO\CreateAnswerCommentDTO;
use Modules\Publication\DTO\UpdateAnswerCommentDTO;
use Modules\Publication\Http\Requests\CreateAnswerCommentRequest;
use Modules\Publication\Http\Requests\IndexAnswerCommentRequest;
use Modules\Publication\Http\Requests\UpdateAnswerCommentRequest;
use Modules\Publication\Http\Resources\AnswerCommentResource;
use Modules\Publication\Http\Resources\AnswerCommentResourceCollection;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Repositories\AnswerCommentRepository;
use Modules\Publication\Services\AnswerCommentService;
use OpenApi\Attributes as OA;

class AnswerCommentController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly AnswerCommentRepository $answerComments,
        private readonly AnswerCommentService $service
    ) {}

    /**
     * Return a listing of the publication comments.
     */
    #[OA\Get(path: '/api/v1/answer-comments/list/{comment_id}', tags: ['Answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('AnswerCommentCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function list(IndexAnswerCommentRequest $request, $comment_id): JsonResponse
    {
        $answerComments = $this->answerComments->list($comment_id, $request->get('limit') ?? 5);

        return AnswerCommentResourceCollection::make($answerComments)->toResponse($request);
    }

    /**
     * Create a answer comment.
     */
    #[OA\Post(path: '/api/v1/answer-comments/create', tags: ['Answer comments'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Content',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'content',
                    type: 'string',
                ),
                new OA\Property(
                    property: 'publication_comment_id',
                    type: 'integer',
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Success('AnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function create(CreateAnswerCommentRequest $request)
    {
        $dto = new CreateAnswerCommentDTO($request);
        $comment = $this->service->create($dto);

        return AnswerCommentResource::make($comment);
    }

    /**
     * Edit a answer comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/answer-comments/{answer_id}/edit/', tags: ['Answer comments'], security: [['bearerAuth' => []]])]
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
    #[OpenApi\Responses\Success('AnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function edit(UpdateAnswerCommentRequest $request, int $answer_id): AnswerCommentResource
    {
        $dto = new UpdateAnswerCommentDTO($request);

        $answerComment = AnswerComment::where('id', $answer_id)->first();

        // check if my answer comment
        $this->authorize('canUse', [AnswerComment::class, $answerComment->user_id]);

        $comment = $this->service->update($answerComment, $dto);

        return AnswerCommentResource::make($comment);
    }

    /**
     * Delete a answer comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Delete(path: '/api/v1/answer-comments/{answer_id}/delete', tags: ['Answer comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('AnswerComment')]
    #[OpenApi\Responses\Unauthorized]
    public function delete($answer_id): array
    {
        $answerComment = AnswerComment::where('id', $answer_id)->first();

        // check if my answer comment
        $this->authorize('canUse', [AnswerComment::class, $answerComment->user_id]);

        $this->service->delete($answerComment);

        return [
            'data' => 'Answer Comment deleted successfully!',
        ];
    }
}
