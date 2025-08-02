<?php

declare(strict_types=1);

namespace Modules\Post\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;

class PostEloquentBuilder extends Builder
{
    /**
     * Load a category.
     */
    public function withCategory(): self
    {
        return $this->with('category');
    }

    /**
     * Non archived
     */
    public function nonArchived(): self
    {
        return $this->where('is_archive', 0);
    }

    /**
     * Filter by category IDs.
     */
    public function categoryIds(?array $ids = null): self
    {
        return $this->when($ids, fn (Builder $query) => $query->whereHas('category', function ($queryBuilder) use ($ids) {
            $queryBuilder->whereIn('category_id', $ids);
        }));
    }

    /**
     * Filter by a type.
     */
    public function categoryTopic(?string $topic = null): self
    {
        if (is_null($topic)) {
            return $this;
        }

        return $this->where('type', $topic);
    }

    /**
     * Filter by count.
     */
    public function limitation(int|string|null $value = null): self
    {
        return $this->when($value, fn (Builder $query) => $query->limit($value));
    }
}
