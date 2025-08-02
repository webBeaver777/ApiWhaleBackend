<?php

namespace Modules\TextTestimonial\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\TextTestimonial\Http\OpenApi\Schemas\TextTestimonialStoreCollectionSchema;

#[TextTestimonialStoreCollectionSchema]
class TestimonialStoreResourseJson extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ratingCount' => $this->estimation,
            'text' => $this->description,
            'created_at' => Carbon::parse($this->created_at)->toDateTimeString(),
        ];
    }
}
