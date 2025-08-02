<?php

namespace Modules\ForceCoin\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\ForceCoin\Models\About;

class AboutController extends BaseController
{
    public function index(): JsonResponse
    {
        $about = About::all();

        $about->each(function ($item) {
            $translations = $item->translations()->get()->groupBy('field');

            $item->translations = $translations;
        });

        return response()->json($about);
    }
}
