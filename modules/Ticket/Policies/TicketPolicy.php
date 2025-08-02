<?php

declare(strict_types=1);

namespace Modules\Ticket\Policies;

use Modules\Ticket\Models\Ticket;
use Modules\User\Models\User;

class TicketPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user): ?bool
    {
        if ($user->id == 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any tickets.
     */
    public function viewAny(User $user, int $userId): bool
    {
        return $user->id == $userId;
    }

    /**
     * Determine whether the user can view the ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->id == $ticket->user_id;
    }
}
