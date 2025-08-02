<?php

declare(strict_types=1);

namespace Modules\Ticket\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;

class TicketMessageEloquentBuilder extends Builder
{
    /**
     * Load a user.
     */
    public function withUser(): self
    {
        return $this->with('user');
    }

    /**
     * Load attachments.
     */
    public function withAttachments(): self
    {
        return $this->with('attachments');
    }

    /**
     * Filter by a ticket ID.
     */
    public function ticket(?int $id = null): self
    {
        return $this->when($id, function (Builder $query) use ($id) {
            $query->where('ticket_id', '=', $id);
        });
    }
}
