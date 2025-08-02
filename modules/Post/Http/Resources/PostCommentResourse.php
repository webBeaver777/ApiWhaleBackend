<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\UserResource;

class PostCommentResourse extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'content' => $this['content'],
            'author' => UserResource::make($this->author),
            'created_at' => $this['created_at'],
        ];
    }
}
