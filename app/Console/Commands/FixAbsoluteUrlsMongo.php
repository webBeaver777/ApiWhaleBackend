<?php

namespace App\Console\Commands;

use App\Repositories\MongoRepositoryInterface;
use Illuminate\Console\Command;

class FixAbsoluteUrlsMongo extends Command
{
    private $needle = '.com';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-absolute-urls-mongo';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update avatar url in mongo';

    public function __construct(
        private readonly MongoRepositoryInterface $repository,
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = 100;
        $total = $this->repository->subscribe->getTotal();

        if (! $total) {
            return;
        }

        $progressBar = $this->output->createProgressBar($total);
        $progressBar->start();

        $pages = ceil($total / $limit);
        for ($page = 1; $page <= $pages; $page++) {
            foreach ($this->repository->subscribe->getChunked($page, $limit)->get() as $user) {

                if ($slice = (int) strpos($user['avatar'], $this->needle)) {
                    $slice = $slice + strlen($this->needle);
                }

                if ($slice) {
                    $avatar = ltrim(substr($user['avatar'], $slice), '/');

                    $this->repository->subscribe
                        ->query()
                        ->where('id', $user['id'])
                        ->update([
                            'avatar' => $avatar,
                        ]);
                }

                $progressBar->advance();
            }
        }

        $progressBar->finish();
    }
}
