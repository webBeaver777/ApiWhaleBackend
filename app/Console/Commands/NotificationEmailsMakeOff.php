<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\NotificationUsers\Models\NotificationUser;
use Modules\User\Models\User;

class NotificationEmailsMakeOff extends Command
{
    private int $chunkSize = 2000;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notification-emails-make-off';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notification emails make off';

    /**
     * Execute the console command.
     *
     * @throws \JsonException
     */
    public function handle()
    {
        $progressBar = $this->output->createProgressBar(User::count());
        $progressBar->start();

        $blocked_notification_ids = collect(config('notification.list'))->filter(function ($item) {
            return true;
            // return $item['is_work'] === true;
        })->pluck('id');

        User::chunk($this->chunkSize, function ($users) use ($progressBar, $blocked_notification_ids) {

            $insert = $users->pluck('id')->map(function ($user_id) use ($blocked_notification_ids) {
                return [
                    'user_id' => $user_id,
                    'provider' => 'mail',
                    'blocked' => json_encode($blocked_notification_ids->toArray(), JSON_THROW_ON_ERROR),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            });

            NotificationUser::insertOrIgnore($insert->toArray());

            $progressBar->advance($users->count());
        });

        $progressBar->finish();
    }
}
