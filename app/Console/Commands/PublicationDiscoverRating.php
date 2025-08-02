<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationDiscoverConfig;

class PublicationDiscoverRating extends Command
{
    private int $count = 0;

    private array $ratings = [
        'like' => 10,
        'comment' => 50,
        'view' => 2,
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:publication-discover-rating';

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
        foreach ($this->ratings as $key => $value) {

            $query = PublicationDiscoverConfig::query();

            $model = $query->where('type', $key)->first();

            if (empty($model)) {
                $query->insert([
                    'type' => $key,
                    'rating' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $model->update([
                    'rating' => $value,
                ]);
            }
        }

        Publication::query()
            ->chunk(50, function ($publications) {
                foreach ($publications as $publication) {
                    if ($publication->like_count || $publication->view_count) {

                        $config = $publication->config;

                        if (empty($config)) {
                            $publication->config()->create([
                                'view_count' => $publication->view_count,
                                'like_count' => $publication->like_count,
                            ]);
                        } else {
                            $config->update([
                                'view_count' => $publication->view_count,
                                'like_count' => $publication->like_count,
                            ]);
                        }

                        $this->count++;
                    }
                }
            });

        $this->info("Update {$this->count} ratings started!");
    }
}
