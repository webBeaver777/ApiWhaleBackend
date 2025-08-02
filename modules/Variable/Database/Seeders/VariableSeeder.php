<?php

namespace Modules\Variable\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Variable\Models\Variable;

class VariableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @command php artisan db:seed --class=\\Modules\\Variable\\Database\\Seeders\\VariableSeeder
     */
    public function run(): void
    {
        Variable::factory()->count(10)->create();
    }
}
