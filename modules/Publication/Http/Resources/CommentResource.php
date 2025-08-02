<?php

declare(strict_types=1);

namespace Modules\Publication\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Publication\Http\OpenApi\Schemas\CommentSchema;
use Modules\Publication\Models\PublicationComment;
use Modules\User\Http\Resources\UserResource;

/**
 * @property PublicationComment $resource
 */
#[CommentSchema]
class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $answerCount = $this->resource->answerComments->count();

        return [
            'id' => $this->whenNotNull($this->resource->id),
            'publication_id' => $this->whenNotNull($this->resource->publication_id),
            'author' => UserResource::make($this->resource->user),
            'content' => $this->whenNotNull($this->resource->content),
            'child_comments' => AnswerCommentResourceCollection::make(
                $this->resource->answerComments->take(-2)->reverse()
            ),
            'more_replies' => $answerCount > 2,
            'answer_count' => $answerCount,
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
