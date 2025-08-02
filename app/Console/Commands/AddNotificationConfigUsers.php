<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;

class AddNotificationConfigUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-notification-config-users';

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
        $this->info('Starting to add notifications to users...');

        $notifications = config('notification.list');

        $notificationData = [];
        foreach ($notifications as $notification) {
            $notificationData[] = [
                'id' => $notification['id'],
                'alias' => $notification['alias'],
                'is_work' => (bool) $notification['is_work'],
            ];
        }

        User::chunk(1000, function ($users) use ($notificationData) {
            $data = [];
            $now = now();

            foreach ($users as $user) {
                foreach ($notificationData as $notification) {
                    $data[] = [
                        'user_id' => $user->id,
                        'notification_id' => $notification['id'],
                        'provider' => 'app',
                        'active' => $notification['is_work'],
                        'created_at' => $now,
                        'updated_at' => $now,
                        'alias' => $notification['alias'],
                    ];
                    $data[] = [
                        'user_id' => $user->id,
                        'notification_id' => $notification['id'],
                        'provider' => 'mail',
                        'active' => $notification['is_work'],
                        'created_at' => $now,
                        'updated_at' => $now,
                        'alias' => $notification['alias'],
                    ];
                }
            }

            // Insert data in larger chunks to avoid memory issues and reduce database queries
            DB::table('notification_users')->insert($data);
        });

        $this->info('Notifications added to all users successfully.');

        return 0;
    }
}
