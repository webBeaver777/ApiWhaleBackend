<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Publication\Models\AnswerComment;

class PublicationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:publication-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $publicationAnswer = AnswerComment::all();

        if ($publicationAnswer->isEmpty()) {
            return;
        }

        foreach ($publicationAnswer as $answer) {
            $answer->publication_id = $answer->publicationComment->publication_id;
            $answer->save();
        }
    }
}
