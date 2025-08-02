<?php

namespace Modules\Roadmap\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Roadmap\Http\Resources\IndexRoadmapResource;
use Modules\Roadmap\Services\RoadmapService;

class RoadmapController extends BaseController
{
    private RoadmapService $service;

    public function __construct(RoadmapService $service)
    {
        $this->service = $service;
    }

    public function index(): AnonymousResourceCollection
    {
        $roadmap = $this->service->index();

        return IndexRoadmapResource::collection($roadmap);
    }
}
