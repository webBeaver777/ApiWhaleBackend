<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NegativeActionsFix extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:negative-actions-fix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        $collection = $this->client->collection('actions')->select([
            'user_id',
            'publications.active_likes',
            'publications.passive_likes',
            'posts.active_likes',
            'subscribe.active_follows',
            'subscribe.passive_follows',
        ]);

        $unsets = [];
        foreach ($collection->get() as $item) {

            foreach ([
                'publications',
                'posts',
                'subscribe',
            ] as $section_alias) {

                foreach ([
                    'active_likes',
                    'passive_likes',
                    'active_follows',
                    'passive_follows',
                ] as $action_alias) {

                    $value = $item[$section_alias][$action_alias] ?? 0;
                    $alias = sprintf('%s.%s', $section_alias, $action_alias);

                    if ($value < 0) {
                        $unsets[$item['user_id']][] = $alias;
                    }
                }
            }
        }

        foreach ($unsets as $user_id => $list) {
            $userActionRepository = $this->client->collection('actions')
                ->where('user_id', $user_id);

            $userActionRepository->unset($list);
        }

        $this->info(sprintf('updated %s objects', count($unsets)));
    }
}
