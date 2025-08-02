<?php

declare(strict_types=1);

namespace Modules\Variable\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;

class VariableEloquentBuilder extends Builder
{
    /**
     * Filter by keys.
     */
    public function keys(?array $keys = null): self
    {
        return $this->when($keys, fn (Builder $query) => $query->whereIn('key', $keys));
    }
}
