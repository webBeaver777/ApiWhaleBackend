<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\UserResource;

class PostCommentAnswerResourceCollection extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenNotNull($this->resource->id),
            'content' => $this->whenNotNull($this->resource->content),
            'author' => UserResource::make($this->resource->user),
            'post_id' => $this->whenNotNull($this->resource->post_id),
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
