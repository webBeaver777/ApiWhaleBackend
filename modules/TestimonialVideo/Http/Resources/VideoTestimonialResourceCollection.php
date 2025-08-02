<?php

declare(strict_types=1);

namespace Modules\TestimonialVideo\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\TestimonialVideo\Http\OpenApi\Schemas\VideoTestimonialCollectionSchema;

#[VideoTestimonialCollectionSchema]
class VideoTestimonialResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
