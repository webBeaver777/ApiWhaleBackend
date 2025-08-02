<?php

namespace Modules\Contest\Tests\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dt = Carbon::now();
        DB::table('contests')->insert([
            'id' => 1,
            'date_of' => $dt->year.'-'.$dt->month.'-'.$dt->day,
            'date_to' => $dt->year.'-'.$dt->month.'-'.$dt->day,
        ]);
    }
}
