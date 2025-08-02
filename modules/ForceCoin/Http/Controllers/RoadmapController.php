<?php

namespace Modules\ForceCoin\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\ForceCoin\Models\Roadmap;

class RoadmapController extends BaseController
{
    public function index(): JsonResponse
    {
        $roadmaps = Roadmap::orderBy('sort_id', 'asc')->get();

        $roadmaps->each(function ($roadmap) {
            $roadmap->items = json_decode($roadmap->items, true);

            $translations = $roadmap->translations()->get()->groupBy('field');

            $translations->each(function ($group, $field) {
                if ($field === 'items') {
                    $group->each(function ($translation) {
                        $translation->text = json_decode($translation->text, true);
                    });
                }
            });

            $roadmap->translations = $translations;
        });

        return response()->json($roadmaps);
    }
}
