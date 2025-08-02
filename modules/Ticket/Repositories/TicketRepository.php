<?php

declare(strict_types=1);

namespace Modules\Ticket\Repositories;

use App\Models\AdminList;
use Cache;
use Modules\Ticket\Http\RequestQueries\TicketRequestQuery;
use Modules\Ticket\Models\Ticket;

class TicketRepository
{
    /**
     * Returns all tickets.
     */
    public function getAll(TicketRequestQuery $query)
    {
        $ticketBuilder = Ticket::query()
            ->user($query->userId);

        $total = $ticketBuilder->count();

        $ticketList = $ticketBuilder
            ->withStatus($query->withStatus)
            ->withTopic($query->withTopic)
            ->orderBy('created_at', 'desc')
            ->simplePaginate($query->limit);

        // get admin list and caching
        $adminList = Cache::remember('admin.list', 3600, function () {
            return AdminList::all()->pluck('id');
        });

        $ticketsWithCount = $ticketList->map(
            fn ($ticket) => $ticket->loadCount([
                'messages' => function ($query) use ($adminList) {
                    $query->where('is_read', false)
                        ->whereIn('user_id', $adminList);
                },
            ])
        );

        return [$total, $ticketsWithCount];
    }

    /**
     * Returns a ticket.
     */
    public function get(TicketRequestQuery $query): Ticket
    {
        /** @var Ticket $ticket */
        $ticket = Ticket::query()
            ->withTopic($query->withTopic)
            ->withStatus($query->withStatus)
            ->withUser($query->withUser)
            ->withAdmin($query->withAdmin)
            ->find($query->ticketId);

        if (! $ticket) {
            abort(404, 'Ticket is not found');
        }

        return $ticket;
    }
}
