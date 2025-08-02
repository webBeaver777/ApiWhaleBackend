<?php

declare(strict_types=1);

namespace Modules\Ticket\Observers;

use App\Models\Message as TicketMessage;
use Websockets;

class TicketMessageObserver
{
    public function created(TicketMessage $message): void
    {
        /*
        Websockets::event('notification-ticket-update')
            ->toUsers([
                $message->ticket->user_id
            ])->send( sprintf('Ticket %s updated!', $message->ticket->id), '', [
                'id' => $message->ticket->id,
            ]);
        */
    }
}
