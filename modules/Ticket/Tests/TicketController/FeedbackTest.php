<?php

namespace Modules\Ticket\Tests\TicketController;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Tests\TicketBase;

class FeedbackTest extends TicketBase
{
    public function test_feedback_auth_401(): void
    {
        $ticket = Ticket::all()->random();

        $this
            ->post(sprintf('/api/v1/ticket/%s/feedback', $ticket->id))
            ->assertStatus(401);
    }

    /**
     * Test ticket send feedback.
     */
    public function test_feedback_200()
    {
        $ticket = Ticket::all()->random();

        $ticket->messages()->create([
            'user_id' => 100,
            'message' => 'Moderator answer',
        ]);

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id));

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/feedback', $ticket->id), [
                'rank' => 4,
                'feedback' => 'This is feedback',
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $ticket->id,
                    'feedback' => 'This is feedback',
                    'rank' => 4,
                ],
            ]);
    }

    /**
     * Test ticket send feedback someone.
     */
    public function test_feedback_someone_401()
    {
        $ticket = Ticket::all()->random();

        $ticket->messages()->create([
            'user_id' => 100,
            'message' => 'Moderator answer',
        ]);

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id));

        $this
            ->authUserId(405)
            ->post(sprintf('/api/v1/ticket/%s/feedback', $ticket->id), [
                'rank' => 4,
                'feedback' => 'This is feedback',
            ])
            ->assertStatus(401);
    }

    /**
     * Test feedback without text
     */
    public function test_feedback_without_data_422()
    {
        $ticket = Ticket::all()->random();

        $ticket->messages()->create([
            'user_id' => 100,
            'message' => 'Moderator answer',
        ]);

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id));

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/feedback', $ticket->id))
            ->assertStatus(422);
    }

    public function test_feedback_with_rank_200()
    {
        $ticket = Ticket::all()->random();

        $ticket->messages()->create([
            'user_id' => 100,
            'message' => 'Moderator answer',
        ]);

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/close', $ticket->id));

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/ticket/%s/feedback', $ticket->id), [
                'rank' => 4,
            ])
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $ticket->id,
                    'feedback' => null,
                    'rank' => 4,
                ],
            ]);
    }
}
