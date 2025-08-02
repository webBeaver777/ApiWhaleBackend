<?php

namespace Modules\TextTestimonial\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\TextTestimonial\Http\OpenApi\Schemas\TextTestimonialCollectionSchema;
use Modules\TextTestimonial\Models\TestimonialText;

#[TextTestimonialCollectionSchema]
class TestimonialResourseCollection extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request)
    {
        return [
            'count' => TestimonialText::where('status', 'accepted')->count(),
            'rating' => round(TestimonialText::where('status', 'accepted')->avg('estimation'), 1),
            'reviews' => TestimonialResourseJson::collection($this->collection),
        ];
    }
}
