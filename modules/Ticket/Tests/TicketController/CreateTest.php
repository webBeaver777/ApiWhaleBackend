<?php

namespace Modules\Ticket\Tests\TicketController;

use Illuminate\Http\UploadedFile;
use Modules\Ticket\Tests\TicketBase;

class CreateTest extends TicketBase
{
    public function test_create_auth_401(): void
    {
        $this
            ->post('/api/v1/ticket/create')
            ->assertStatus(401);
    }

    /**
     * Test ticket create.
     */
    public function test_create_is_200()
    {
        $this
            ->authUserId(401)
            ->post('/api/v1/ticket/create', [
                'custom_topic' => 'Custom topic',
                'incident_date' => now()->format('Y-m-d'),
                'message' => 'This is the message',
            ])
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }

    /**
     * Test ticket create without message.
     */
    public function test_create_without_message_is_200()
    {
        $this
            ->authUserId(403)
            ->post('/api/v1/ticket/create', [
                'custom_topic' => 'Custom topic',
                'incident_date' => now()->format('Y-m-d'),
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors',
            ]);
    }

    /**
     * Test ticket create with concrete topic.
     */
    public function test_create_with_topic_is_200()
    {
        $this
            ->authUserId(403)
            ->post('/api/v1/ticket/create', [
                'topic_id' => 2,
                'incident_date' => now()->format('Y-m-d'),
                'message' => 'This is the message',
            ])
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }

    /**
     * Test ticket create with concrete topic.
     */
    public function test_create_with_undefined_topic_is_422()
    {
        $this
            ->authUserId(403)
            ->post('/api/v1/ticket/create', [
                'topic_id' => 999,
                'incident_date' => now()->format('Y-m-d'),
                'message' => 'This is the message',
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors',
            ]);
    }

    /**
     * Test ticket create with attachments.
     */
    public function test_ticket_create_with_attachments_is_200()
    {
        $this
            ->authUserId(403)
            ->post('/api/v1/ticket/create', [
                'custom_topic' => 'Custom topic',
                'incident_date' => now()->format('Y-m-d'),
                'message' => 'This is the message',
                'files' => [
                    UploadedFile::fake()->image('file.jpg'),
                    UploadedFile::fake()->image('file.png'),
                ],
            ])
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }
}
