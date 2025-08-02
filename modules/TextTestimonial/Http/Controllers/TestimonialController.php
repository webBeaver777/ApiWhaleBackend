<?php

namespace Modules\TextTestimonial\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\TextTestimonial\Http\Requests\StoreTestimonialRequest;
use Modules\TextTestimonial\Http\Resources\TestimonialResourseCollection;
use Modules\TextTestimonial\Http\Resources\TestimonialStoreResourseJson;
use Modules\TextTestimonial\Services\TestimonialService;
use OpenApi\Attributes as OA;

class TestimonialController extends BaseController
{
    private TestimonialService $service;

    public function __construct(TestimonialService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: '/api/v1/testimonials', tags: ['TextTestimonial'])]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('TextTestimonialCollection')]
    public function index(Request $request): TestimonialResourseCollection
    {
        $testimonial = $this->service->index($request);

        return new TestimonialResourseCollection($testimonial);
    }

    #[OA\Post(path: '/api/v1/testimonials', tags: ['TextTestimonial'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Query object containing the query parameters',
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'estimation',
                        type: 'text'
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'text'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\Success('TextTestimonialStoreCollection')]
    public function store(StoreTestimonialRequest $request): TestimonialStoreResourseJson
    {
        $testimonial = $this->service->store($request);

        return new TestimonialStoreResourseJson($testimonial);
    }
}
