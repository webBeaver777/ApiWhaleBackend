<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Models\PostCategory;

/**
 * @property PostCategory $resource
 */
class PostCategoryResource extends JsonResource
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
        ];
    }
}
