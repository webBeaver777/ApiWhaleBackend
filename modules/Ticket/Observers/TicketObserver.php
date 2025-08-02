<?php

declare(strict_types=1);

namespace Modules\Ticket\Observers;

use App\Models\AdminList;
use Cache;
use Modules\Ticket\Models\Ticket;

class TicketObserver
{
    private int $closed_status_id = 3;

    public function updating(Ticket $ticket): void
    {
        if ($ticket->isDirty('status_id') && (int) $ticket->status_id === $this->closed_status_id) {

            if ($this->hasAdminMessages($ticket)) {
                $ticket->allow_feedback = 1;
            }
        }
    }

    private function hasAdminMessages(Ticket $ticket): bool
    {
        $adminList = Cache::remember('admin.list', 3600, function () {
            return AdminList::all()->pluck('id');
        });

        $messageList = $ticket->messages->pluck('user_id');

        return $adminList->intersect($messageList)->count() > 0;
    }
}
