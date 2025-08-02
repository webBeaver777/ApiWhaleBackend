<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomePostsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'news_posts' => new PostResourceCollection($this->resource->skip(0)->take(3)),
            'events_posts' => new PostResourceCollection($this->resource->skip(3)->take(3)),
        ];
    }
}
