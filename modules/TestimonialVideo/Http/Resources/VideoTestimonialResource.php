<?php

declare(strict_types=1);

namespace Modules\TestimonialVideo\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\TestimonialVideo\Http\OpenApi\Schemas\VideoTestimonialSchema;
use Modules\TestimonialVideo\Models\VideoTestimonial;

/**
 * @property VideoTestimonial $resource
 */
#[VideoTestimonialSchema]
class VideoTestimonialResource extends JsonResource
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
            'title' => $this->whenNotNull($this->resource->title),
            'description' => $this->whenNotNull($this->resource->description),
            'person_name' => $this->whenNotNull($this->resource->person_name),
            'rating' => $this->whenNotNull($this->resource->rating),
            'video_link' => $this->whenNotNull($this->resource->video_link),
            'priority' => $this->whenNotNull($this->resource->priority),
            'image_desktop' => $this->whenNotNull($this->resource->image_desktop),
            'image_mobile' => $this->whenNotNull($this->resource->image_mobile),
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
