<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteActionsLevels extends Command
{
    private $client;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-actions-levels';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete actions and levels';

    public function __construct()
    {
        $this->client = DB::connection('mongodb');
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->client->dropCollection('actions');
        $this->client->dropCollection('levels');

        $this->info('levels and actions are deleted!');
    }
}
