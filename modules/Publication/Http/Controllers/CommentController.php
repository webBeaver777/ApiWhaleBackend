<?php

namespace Modules\Publication\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Publication\DTO\CreateCommentDTO;
use Modules\Publication\DTO\UpdateCommentDTO;
use Modules\Publication\Http\Requests\IndexCommentRequest;
use Modules\Publication\Http\Requests\PostCommentRequest;
use Modules\Publication\Http\Resources\CommentResource;
use Modules\Publication\Http\Resources\CommentResourceCollection;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Services\CommentService;
use OpenApi\Attributes as OA;

class CommentController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly CommentService $service
    ) {}

    /**
     * Return a listing of the publication comments.
     */
    #[OA\Get(path: '/api/v1/comments/{id}', tags: ['Publication comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Parameters\Query\Limit]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('CommentCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function list(IndexCommentRequest $request, Publication $publication)
    {
        $comments = $this->service->list($publication, (int) $request->get('limit') ?? 10);

        return CommentResourceCollection::make($comments)->toResponse($request);
    }

    /**
     * Create a comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/comments/{id}/create', tags: ['Publication comments'], security: [['bearerAuth' => []]])]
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
    #[OpenApi\Responses\Success('Comment')]
    #[OpenApi\Responses\Unauthorized]
    public function create(PostCommentRequest $request, Publication $publication)
    {
        $dto = new CreateCommentDTO($request);
        $comment = $this->service->create($publication, $dto);

        return CommentResource::make($comment);
    }

    /**
     * Edit a comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/comments/edit/{id}', tags: ['Publication comments'], security: [['bearerAuth' => []]])]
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
    #[OpenApi\Responses\Success('Comment')]
    #[OpenApi\Responses\Unauthorized]
    public function edit(PostCommentRequest $request, PublicationComment $comment)
    {
        $dto = new UpdateCommentDTO($request);

        // check if my comment
        $this->authorize('canUse', [PublicationComment::class, $comment->user_id]);
        $comment = $this->service->update($comment, $dto);

        return CommentResource::make($comment);
    }

    /**
     * Delete a comment.
     *
     * @throws AuthorizationException
     */
    #[OA\Delete(path: '/api/v1/comments/delete/{id}', tags: ['Publication comments'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('Comment')]
    #[OpenApi\Responses\Unauthorized]
    public function delete(PublicationComment $comment)
    {
        // check if my comment
        $this->authorize('canUse', [PublicationComment::class, $comment->user_id]);

        $this->service->delete($comment);

        return [
            'data' => 'Comment deleted successfully!',
        ];
    }
}
