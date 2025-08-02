<?php

declare(strict_types=1);

namespace Modules\Notification\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Notification\Models\Notification;
use Modules\Translation\Models\Translation;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @command php artisan db:seed --class=\\Modules\\Notification\\Database\\Seeders\\NotificationSeeder
     */
    public function run(): void
    {
        Notification::factory()
            ->count(5)
            ->has(Translation::factory()->title()->count(3), 'translatable')
            ->has(Translation::factory()->content()->count(3), 'translatable')
            ->create();
    }
}
