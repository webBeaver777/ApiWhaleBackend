<?php

declare(strict_types=1);

namespace Modules\Notification\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @command php artisan db:seed --class=\\Modules\\Notification\\Database\\Seeders\\DatabaseSeeder
     */
    public function run(): void
    {
        $this->call(NotificationSeeder::class);
        $this->call(NotificationStatusSeeder::class);
    }
}
