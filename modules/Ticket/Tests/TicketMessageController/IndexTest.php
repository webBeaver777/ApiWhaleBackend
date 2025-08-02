<?php

namespace Modules\Ticket\Tests\TicketMessageController;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class IndexTest extends TicketBase
{
    /**
     * Test ticket non auth messages.
     */
    public function test_ticket_auth_401()
    {
        $ticket = Ticket::all()->random();

        $this
            ->get(sprintf('/api/v1/ticket/%s/messages', $ticket->id))
            ->assertStatus(401);
    }

    /**
     * Test ticket messages.
     */
    public function test_ticket_messages_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->get(sprintf('/api/v1/ticket/%s/messages', $ticket->id))
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                    ],
                ],
            ]);
    }

    public function test_ticket_messages_notfound_404()
    {
        $this
            ->authUserId(400)
            ->get(sprintf('/api/v1/ticket/%s/messages', 999999999))
            ->assertStatus(404);
    }
}
