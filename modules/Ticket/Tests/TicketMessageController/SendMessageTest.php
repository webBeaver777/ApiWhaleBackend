<?php

namespace Modules\Ticket\Tests\TicketMessageController;

use Illuminate\Http\UploadedFile;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class SendMessageTest extends TicketBase
{
    /**
     * Test ticket send message.
     */
    public function test_ticket_send_message_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/send-message', $ticket->id), [
                'message' => 'This is the message',
            ])
            ->assertStatus(201)
            ->assertJson([
                'data' => [
                    'message' => 'This is the message',
                ],
            ]);
    }

    /**
     * Test ticket send message with attachments.
     */
    public function test_ticket_send_message_with_attachments_is_200()
    {
        $ticket = Ticket::all()->random();

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/send-message', $ticket->id), [
                'message' => 'This is the message',
                'files' => [
                    UploadedFile::fake()->image('file.jpg'),
                    UploadedFile::fake()->image('file.png'),
                ],
            ])
            ->assertStatus(201)
            ->assertJson([
                'data' => [
                    'message' => 'This is the message',
                    'files' => [
                        [
                            'id' => 1,
                        ],
                        [
                            'id' => 2,
                        ],
                    ],
                ],
            ]);
    }
}
