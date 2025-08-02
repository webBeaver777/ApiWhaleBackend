<?php

namespace Modules\Terms\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\Terms\Http\Resources\IndexTermsResource;
use Modules\Translation\Models\Translation;

class TermsController extends BaseController
{
    public function index()
    {
        $translations = Translation::query()
            ->where('translatable_type', 'terms')
            ->get()
            ->groupBy('translatable_id');

        return IndexTermsResource::collection($translations);
    }
}
