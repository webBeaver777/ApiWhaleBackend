<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\RequestQueries;

use Illuminate\Http\Request;

class TicketMessageRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        readonly public ?int $ticketId = null,
        readonly public int $perPage = 10,
        readonly public int $page = 1,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request, ?int $ticketId = null): self
    {
        return new self(
            ticketId: $ticketId,
            perPage: $request->input('per_page', 10),
            page: $request->input('page', 1),
        );
    }
}
