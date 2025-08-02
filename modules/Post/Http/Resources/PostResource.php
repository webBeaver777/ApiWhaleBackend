<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Http\OpenApi\Schemas\PostSchema;
use Modules\Post\Models\Post;

/**
 * @property Post $resource
 */
#[PostSchema]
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
            'id' => $this->whenNotNull($this->resource->id),
            'title' => [
                'en' => $this->whenNotNull($this->resource->name),
                'ru' => $this->whenNotNull($this->resource->name_ru),
            ],
            'content' => [
                'en' => $this->whenNotNull($this->resource->body),
                'ru' => $this->whenNotNull($this->resource->body_ru),
            ],
            'short_content' => [
                'en' => $this->whenNotNull($this->resource->short_body),
                'ru' => $this->whenNotNull($this->resource->short_body_ru),
            ],
            'image' => [
                'en' => $this->whenNotNull($this->resource->img_path),
                'ru' => $this->whenNotNull($this->resource->img_path_ru),
            ],
            'category' => PostCategoryResourceCollection::make($this->resource->category),
            'date_event' => $this->whenNotNull($this->resource->date_event),
            'type' => $this->whenNotNull($this->resource->type),
            'created_at' => $this->whenNotNull($this->resource->created_at),

            'is_favorite' => $this->whenNotNull($this->resource->is_favorite),
            'views' => $this->whenNotNull($this->resource->views),
            'likes' => $this->whenNotNull($this->resource->likes_count),
            'my_like' => $this->whenNotNull($this->resource->myLike),

            'seo_title' => $this->whenNotNull($this->resource->title),
            'seo_description' => $this->whenNotNull($this->resource->description),
            'seo_keywords' => $this->whenNotNull($this->resource->keywords),
            'comment_count' => $this->whenNotNull($this->resource->getCount()),
        ];
    }
}
