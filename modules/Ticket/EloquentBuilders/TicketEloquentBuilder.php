<?php

declare(strict_types=1);

namespace Modules\Ticket\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;

class TicketEloquentBuilder extends Builder
{
    /**
     * Load a status.
     */
    public function withStatus(bool $is = true): self
    {
        return $is ? $this->with('status') : $this;
    }

    /**
     * Load a topic.
     */
    public function withTopic(bool $is = true): self
    {
        return $is ? $this->with('topic') : $this;
    }

    /**
     * Load a status.
     */
    public function withUser(bool $is = true): self
    {
        return $is ? $this->with('user') : $this;
    }

    /**
     * Load a status.
     */
    public function withAdmin(bool $is = true): self
    {
        return $is ? $this->with('admin') : $this;
    }

    /**
     * Filter by a user ID.
     */
    public function user(?int $id = null): self
    {
        return $this->when($id, function (Builder $query) use ($id) {
            $query->where('user_id', '=', $id);
        });
    }
}
