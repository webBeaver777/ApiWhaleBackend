<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Tests\TicketBase;

class GetTopicsTest extends TicketBase
{
    public function test_get_topics_auth_401(): void
    {
        $this
            ->get('/api/v1/ticket/topics')
            ->assertStatus(401);
    }

    /**
     * Test ticket topics.
     */
    public function test_ticket_topics_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/ticket/topics')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                    ],
                ],
            ]);
    }
}
