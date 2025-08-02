<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class CloseTicketTest extends TicketBase
{
    public function test_ticket_close_auth_401(): void
    {
        $ticket = Ticket::all()->random();

        $this
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id))
            ->assertStatus(401);
    }

    /**
     * Test ticket close.
     */
    public function test_ticket_close_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id))
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $ticket->id,
                    'status_id' => '3',
                ],
            ]);
    }

    /**
     * Test ticket close someone.
     */
    public function test_ticket_close_from_someone_401()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(405)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id))
            ->assertStatus(401);
    }

    public function test_ticket_close_notfound_404()
    {
        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', 99999999999))
            ->assertStatus(404);
    }
}
