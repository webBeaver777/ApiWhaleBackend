<?php

namespace Modules\Contest\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Modules\Contest\Models\Contest;

class ContestRepository
{
    protected function getQuery(): Builder
    {
        return Contest::query();
    }

    public function getAll(int $perPage): LengthAwarePaginator
    {
        return $this->getQuery()->paginate($perPage);
    }
}
