<?php

namespace Modules\Roadmap\Services;

use Illuminate\Support\Collection;
use Modules\Roadmap\Models\Roadmap;

class RoadmapService
{
    public function index(): Collection
    {
        return Roadmap::orderBy('sort_id', 'asc')->get();
    }
}
