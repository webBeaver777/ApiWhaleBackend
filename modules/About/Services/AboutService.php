<?php

namespace Modules\About\Services;

use Illuminate\Support\Collection;
use Modules\Translation\Models\Translation;

class AboutService
{
    public function index(): Collection
    {
        return Translation::query()
            ->where('translatable_type', 'about')
            ->get()
            ->groupBy('translatable_id');
    }
}
