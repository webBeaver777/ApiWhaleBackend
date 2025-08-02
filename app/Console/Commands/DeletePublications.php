<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Models\PublicationConfig;
use Modules\Publication\Models\PublicationLike;

class DeletePublications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-publications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete publications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::statement('SET foreign_key_checks=0');

        PublicationLike::truncate();
        PublicationConfig::truncate();
        PublicationComment::truncate();
        AnswerComment::truncate();
        Publication::truncate();

        DB::statement('SET foreign_key_checks=1');

        $this->info('publications are deleted!');
    }
}
