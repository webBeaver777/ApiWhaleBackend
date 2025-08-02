<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\TextTestimonial\Models\TestimonialText;

class DeleteTestimonialTexts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-testimonial-texts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete testimonial texts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        TestimonialText::truncate();

        $this->info('testimonial texts are deleted!');
    }
}
