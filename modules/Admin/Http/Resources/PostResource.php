<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Models\Post;

/**
 * @property Post $resource
 */
class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'is_favorite' => $this->resource->is_favorite,
            'is_archive' => $this->resource->is_archive,
            'name' => $this->resource->name,
            'type' => $this->resource->type,
            'views' => $this->resource->views,
            'categories' => $this->resource->category->pluck('id'),
            'created_at' => $this->resource->created_at,
            'date_event' => $this->resource->date_event,
            'body' => $this->resource->body,
            'img' => $this->resource->img,
            'name_ru' => $this->resource->name_ru,
            'body_ru' => $this->resource->body_ru,
            'img_ru' => $this->resource->img_ru,
        ];
    }
}
