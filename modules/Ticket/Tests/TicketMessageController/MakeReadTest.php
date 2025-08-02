<?php

namespace Modules\Ticket\Tests\TicketMessageController;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class MakeReadTest extends TicketBase
{
    /**
     * Test ticket make-read.
     */
    public function test_ticket_make_read_auth_401()
    {
        $ticket = Ticket::all()->random();

        $this
            ->post('/api/v1/ticket/make-read', [
                'name' => 'John Doe',
                'ticketID' => $ticket->id,
            ])
            ->assertStatus(401);
    }

    /**
     * Test ticket make-read.
     */
    public function test_ticket_make_read_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->post('/api/v1/ticket/make-read', [
                'name' => 'John Doe',
                'ticketID' => $ticket->id,
            ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
            ]);
    }

    public function test_ticket_make_read_without_data_422()
    {
        $this
            ->authUserId(400)
            ->post('/api/v1/ticket/make-read')
            ->assertStatus(422);
    }
}
