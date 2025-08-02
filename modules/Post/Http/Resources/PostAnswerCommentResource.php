<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Http\OpenApi\Schemas\PostAnswerCommentSchema;
use Modules\Post\Models\PostAnswerComment;
use Modules\User\Http\Resources\UserResource;

/**
 * @property PostAnswerComment $resource
 */
#[PostAnswerCommentSchema]
class PostAnswerCommentResource extends JsonResource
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
            'content' => $this->whenNotNull($this->resource->content),
            'author' => UserResource::make($this->resource->user),
            'post_comment_id' => $this->whenNotNull($this->resource->post_comment_id),
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
