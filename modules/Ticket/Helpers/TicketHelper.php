<?php

declare(strict_types=1);

namespace Modules\Ticket\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Ticket\Models\Ticket;

class TicketHelper
{
    public static function saveMessage(Request $request, Ticket $ticket)
    {

        $message = $ticket->messages()->create([
            'message' => $request->message,
            'user_id' => Auth::id(),
            'is_read' => true,
        ]);

        if ($files = $request->files->get('files')) {
            foreach ($files as $file) {
                $hash = Str::random(32);

                Storage::disk('do')->putFileAs('ticket/'.$ticket->id, $file, $hash.'.'.$file->getClientOriginalExtension(), 'public');

                $message->attachments()->create([
                    'path' => 'ticket/'.$ticket->id.'/'.$hash.'.'.$file->getClientOriginalExtension(),
                ]);
            }
        }

        return $message;
    }

    public static function sendFeedback(Request $request, Ticket $ticket)
    {
        $ticket->update([
            'feedback' => $request->feedback,
            'rank' => $request->rank,
            'allow_feedback' => 0,
        ]);

        return $ticket;
    }

    public static function checkDuplicate(Request $request, $user_id)
    {
        $message = $request->message;
        $topic_id = $request->topic_id;
        $custom_topic = $request->custom_topic;

        $message = mb_strtolower($message);

        $ticketQuery = DB::table('messages')
            ->leftJoin('tickets', 'tickets.id', '=', 'messages.ticket_id')
            ->whereRaw('lower(message) like (?)', $message)
            ->where('tickets.user_id', $user_id);

        if (isset($topic_id)) {
            $ticketQuery->where('tickets.topic_id', $topic_id);
        } elseif (isset($custom_topic)) {
            $ticketQuery->where('tickets.custom_topic', $custom_topic);
        } else {
            return null;
        }

        $ticket = $ticketQuery->first();

        return $ticket?->id;
    }
}
