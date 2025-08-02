<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Tests\TicketBase;

class FaqTest extends TicketBase
{
    public function test_faq_auth_401(): void
    {
        $this
            ->get('/api/v1/ticket/faq')
            ->assertStatus(401);
    }

    /**
     * Test ticket faq.
     */
    public function test_faq_is_200()
    {
        $this
            ->authUserId(400)
            ->get('/api/v1/ticket/faq')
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
