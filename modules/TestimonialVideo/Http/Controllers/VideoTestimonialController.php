<?php

namespace Modules\TestimonialVideo\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\TestimonialVideo\Http\Resources\VideoTestimonialResourceCollection;
use Modules\TestimonialVideo\Repositories\VideoTestimonialRepository;
use OpenApi\Attributes as OA;

class VideoTestimonialController extends Controller
{
    private VideoTestimonialRepository $videoTestimonialRepository;

    public function __construct(
        VideoTestimonialRepository $videoTestimonialRepository
    ) {
        $this->videoTestimonialRepository = $videoTestimonialRepository;
    }

    #[OA\Get(path: '/api/v1/video-testimonials', tags: ['VideoTestimonial'])]
    #[OpenApi\Responses\Success('VideoTestimonialCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(): VideoTestimonialResourceCollection
    {
        $videoTestimonials = $this->videoTestimonialRepository->get();

        return new VideoTestimonialResourceCollection($videoTestimonials);
    }
}
