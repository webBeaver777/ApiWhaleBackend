<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class ShowTest extends TicketBase
{
    public function test_show_auth_401(): void
    {
        $ticket = Ticket::all()->random();

        $this
            ->get('/api/v1/tickets/'.$ticket->id)
            ->assertStatus(401);
    }

    /**
     * Test ticket item.
     */
    public function test_show_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->get('/api/v1/tickets/'.$ticket->id)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }

    /**
     * Someone can see my ticket
     */
    public function test_show_for_someone_is_403()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(405)
            ->get('/api/v1/tickets/'.$ticket->id)
            ->assertStatus(403);
    }

    public function test_show_notfound_ticket_404()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/tickets/9999999999')
            ->assertStatus(404);
    }
}
