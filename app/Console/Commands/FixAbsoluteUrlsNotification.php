<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Notification\Models\Notification;

class FixAbsoluteUrlsNotification extends Command
{
    private $chunkSize = 1000;

    private $needle = '.com';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-absolute-urls-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @throws \JsonException
     */
    public function handle()
    {
        $total = Notification::count();

        $progressBar = $this->output->createProgressBar($total);
        $progressBar->start();

        Notification::chunk($this->chunkSize, function ($notifications) use ($progressBar) {
            $notifications->each(function ($notification) {

                if (empty($notification->payload) || $this->getAvatar($notification) === null) {
                    return;
                }

                $avatar_origin = $this->getAvatar($notification);

                if ($slice = (int) strpos($avatar_origin, $this->needle)) {
                    $slice = $slice + strlen($this->needle);
                }

                if ($slice) {

                    $avatar = ltrim(Str::substr($avatar_origin, $slice), '/');

                    $payload = [];
                    foreach (['id', 'name', 'account'] as $key) {
                        if (isset($notification->payload[$key])) {
                            $payload[$key] = $notification->payload[$key];
                        }
                    }

                    $payload['avatar'] = $avatar;

                    Log::channel('events')->info([
                        'origin' => $avatar_origin,
                        'handled' => $avatar,
                    ]);

                    $notification->payload = $payload;
                    $notification->save();
                }
            });

            $progressBar->advance($notifications->count());
        });

        $progressBar->finish();
    }

    private function getAvatar($notification)
    {
        if ($notification->getAttributes()['payload'] === null) {
            return null;
        }

        $avatar = null;
        $payload = json_decode($notification->getAttributes()['payload'], true, 512, JSON_THROW_ON_ERROR);

        if (isset($payload['avatar'])) {
            $avatar = $payload['avatar'];
        }

        return $avatar;
    }
}
