<?php

declare(strict_types=1);

namespace Modules\Ticket\Services;

use Modules\Ticket\Helpers\UploadHelper;

class TicketService
{
    public function storeMessage($request, $ticket)
    {
        $urls = UploadHelper::handleRequest($request, $ticket);

        $message = $ticket->messages()->create([
            'message' => $request->message,
            'user_id' => auth()->id(),
            'is_read' => true,
        ]);

        foreach ($urls as $url) {
            $message->attachments()->create([
                'path' => $url,
            ]);
        }

        return $message;
    }
}
