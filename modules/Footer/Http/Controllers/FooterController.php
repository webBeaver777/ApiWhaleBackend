<?php

namespace Modules\Footer\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\Footer\Http\Resources\IndexFooterResource;
use Modules\Footer\Services\FooterService;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class FooterController extends BaseController
{
    private FooterService $service;

    public function __construct(FooterService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: '/api/v1/footer', tags: ['Footer'])]
    #[OpenApi\Responses\Success('FooterIndexCollection')]
    public function index(): IndexFooterResource
    {
        $footer = $this->service->index();

        return new IndexFooterResource($footer);
    }
}
