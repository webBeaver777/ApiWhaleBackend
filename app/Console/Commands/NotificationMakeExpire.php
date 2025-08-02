<?php

namespace App\Console\Commands;

use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Modules\Notification\Models\Notification;

class NotificationMakeExpire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notification-make-expire';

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
        $progressBar = $this->output->createProgressBar(Notification::count());
        $progressBar->start();

        Notification::chunk(1000, function ($notifications) use ($progressBar) {
            foreach ($notifications as $notification) {
                $created_at = CarbonImmutable::parse($notification->created_at);
                $expires_at = $created_at->addMonths(3);
                $notification->expiresAt($expires_at);
                $notification->save();
            }

            $progressBar->advance($notifications->count());
        });

        $progressBar->finish();
    }
}
