<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Ticket\Models\Ticket;

class TicketsSoftDeletes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:tickets-soft-deletes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tickets soft deletes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Ticket::query()->delete();

        $this->info('All tickets marks as deleted');
    }
}
