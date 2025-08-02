<?php

declare(strict_types=1);

namespace Modules\Variable\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Variable\Http\RequestQueries\VariableRequestQuery;
use Modules\Variable\Models\Variable;

class VariableRepository
{
    /**
     * Returns all posts.
     */
    public function getAll(VariableRequestQuery $query): Collection
    {
        return Cache::remember('variables', 300, function () use ($query) {
            return Variable::query()
                ->keys($query->keys)
                ->get();
        });
    }
}
