<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ChangeWalletCommandNew extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change:wallet-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update users table with new connection and data';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Устанавливаем новое подключение к базе данных
        Config::set('database.connections.db1', [
            'driver' => 'mysql',
            'host' => 'db-mysql-lon1-68505-do-user-11322563-0.b.db.ondigitalocean.com',
            'port' => 25060,
            'database' => 'defaultdb',
            'username' => 'doadmin',
            'password' => 'AVNS_emAZJVkNxvej00yc1-l',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);


        DB::connection('db1')->table('users')
            ->where('account', '0x0000000000000000000000000000000000000000')
            ->update([
                'parent' => '0x0000000000000000000000000000000000000000',
            ]);

        $this->info("0x0000000000000000000000000000000000000000 - обновлён");


        DB::connection('db1')->table('users')
            ->where('parent', '0xfE53b1a1aE303EeD13AB7a9998DAD326Aac1F71f')
            ->update([
                'parent' => '0x0eb9F91Df2dD044D4F1368f041e34C44e8601B7d',
            ]);

        $this->info("0x0eb9F91Df2dD044D4F1368f041e34C44e8601B7d - обновлён");

        return 0;
    }
}