<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\RequestQueries;

use Illuminate\Http\Request;

class TicketRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        public ?int $ticketId = null,
        public ?int $userId = null,
        public int $limit = 5,
        public int $page = 1,
        public bool $withStatus = true,
        public bool $withTopic = true,
        public bool $withUser = true,
        public bool $withAdmin = true,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request, ?int $ticketId = null): self
    {
        return new self(
            ticketId: $ticketId,
            userId: $request->input('user_id'),
            limit: $request->input('limit', 5),
            page: $request->input('page', 1),
        );
    }
}
