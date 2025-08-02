<?php

declare(strict_types=1);

namespace Modules\Publication\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Publication\Http\OpenApi\Schemas\AnswerCommentSchema;
use Modules\Publication\Models\AnswerComment;
use Modules\User\Http\Resources\UserResource;

/**
 * @property AnswerComment $resource
 */
#[AnswerCommentSchema]
class AnswerCommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenNotNull($this->resource->id),
            'publication_comment_id' => $this->whenNotNull($this->resource->publication_comment_id),
            'author' => UserResource::make($this->resource->user),
            'content' => $this->whenNotNull($this->resource->content),
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
