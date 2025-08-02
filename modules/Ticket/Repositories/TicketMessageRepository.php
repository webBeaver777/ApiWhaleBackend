<?php

declare(strict_types=1);

namespace Modules\Ticket\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Ticket\Http\RequestQueries\TicketMessageRequestQuery;
use Modules\Ticket\Models\TicketMessage;

class TicketMessageRepository
{
    /**
     * Returns all tickets.
     */
    public function getAll(TicketMessageRequestQuery $query): LengthAwarePaginator
    {
        return TicketMessage::query()
            ->withUser()
            ->withAttachments()
            ->ticket($query->ticketId)
            ->orderByDesc('id')
            ->paginate($query->perPage, page: $query->page);
    }
}
