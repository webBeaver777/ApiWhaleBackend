<?php

namespace Modules\About\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\About\Http\Resources\IndexAboutResource;
use Modules\About\Services\AboutService;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class AboutController extends BaseController
{
    private AboutService $service;

    public function __construct(AboutService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: '/api/v1/about', tags: ['About'])]
    #[OpenApi\Responses\Success('AboutIndexCollection')]
    public function index()
    {
        $about = $this->service->index();

        return IndexAboutResource::collection($about);
    }
}
