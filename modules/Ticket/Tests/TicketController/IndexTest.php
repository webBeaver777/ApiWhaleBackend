<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Tests\TicketBase;

class IndexTest extends TicketBase
{
    public function test_index_auth_401(): void
    {
        $this
            ->get('/api/v1/tickets')
            ->assertStatus(401);
    }

    /**
     * Test tickets list.
     */
    public function test_get_list_of_tickets_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/tickets')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'page',
                    'total',
                    'list' => [
                        '*' => [
                            'id',
                        ],
                    ],
                ],
            ]);
    }
}
