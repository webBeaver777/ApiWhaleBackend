<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Http\OpenApi\Schemas\PostCommentCollectionSchema;
use Modules\User\Http\Resources\UserResource;

#[PostCommentCollectionSchema]
class PostCommentResourceCollection extends JsonResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'content' => $this->content,
            'author' => UserResource::make($this->author),
            'created_at' => $this->created_at,
            'more_replies' => $this->answers->count() > 2 ? true : false,
            'answer_count' => $this->answers->count(),
            'child_comments' => PostCommentAnswerResourceCollection::collection($this->answers)->take(2),
        ];
    }
}
