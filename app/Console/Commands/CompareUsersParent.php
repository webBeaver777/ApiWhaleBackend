<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CompareUsersParent extends Command
{
    // Определяем сигнатуру команды с опциями
    protected $signature = 'compare:users-parent 
                            {--from= : Начальная дата для сравнения (формат: Y-m-d)}
                            {--to= : Конечная дата для сравнения (формат: Y-m-d)}';

    protected $description = 'Сравнение колонки parent в таблице users между двумя базами данных за определённый период, учитывая updated_at';

    public function handle()
    {
        // Устанавливаем соединение с первой базой данных (база где юзеры заменены)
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

        // Устанавливаем соединение со второй базой данных (старая база данных)
        Config::set('database.connections.db2', [
            'driver' => 'mysql',
            'host' => 'old-prod-db-do-user-11322563-0.h.db.ondigitalocean.com',
            'port' => 25060,
            'database' => 'defaultdb',
            'username' => 'doadmin',
            'password' => 'AVNS_Nr3EZaiJynm00VKPxp6',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        // Получаем значения опций from и to
        $fromDate = $this->option('from');
        $toDate = $this->option('to');

        // Проверяем, что даты указаны и имеют правильный формат
        if ($fromDate && !Carbon::hasFormat($fromDate, 'Y-m-d')) {
            $this->error('Неправильный формат начальной даты. Используйте формат Y-m-d.');

            return;
        }

        if ($toDate && !Carbon::hasFormat($toDate, 'Y-m-d')) {
            $this->error('Неправильный формат конечной даты. Используйте формат Y-m-d.');

            return;
        }

        // Устанавливаем значение по умолчанию для конечной даты, если оно не указано
        $toDate = $toDate ?: Carbon::now()->format('Y-m-d');

        // Если начальная дата не указана, устанавливаем её как минимальную возможную
        $fromDate = $fromDate ?: '1970-01-01';

        // Создаём запрос для первой базы данных с фильтром по дате updated_at
        $users = DB::connection('db1')->table('users')
            ->whereBetween('updated_at', [$fromDate, $toDate])
            ->orderBy('id')
            ->get();

        $totalUsers = $users->count();
        $changedCount = 0;

        // Массив для хранения данных о пользователях с изменённым parent
        $changedUsers = [];

        $this->info("Всего пользователей для обработки: $totalUsers");
        $this->info("Период: с $fromDate по $toDate");

        // Обрабатываем всех пользователей
        foreach ($users as $user) {
            // Ищем пользователя во второй базе данных по ID
            $userFromDb2 = DB::connection('db2')->table('users')->where('id', $user->id)->first();

            // Если пользователь найден и колонка parent отличается
            if ($userFromDb2 && $user->parent != $userFromDb2->parent) {
                $this->info("\nUser ID: $user->id - Parent изменён с $user->parent на $userFromDb2->parent");

                // Обновляем parent в db1 на значение из db2
                DB::connection('db1')->table('users')
                    ->where('id', $user->id)
                    ->update(['parent' => $userFromDb2->parent]);

                $changedCount++;

                // Добавляем информацию о пользователе в массив
                $changedUsers[] = [
                    'account' => $user->id,
                    'parent' => $userFromDb2->parent,
                    'old_parent' => $user->parent,
                    'updated_at' => $user->updated_at,
                ];
            }
        }

        // Сохраняем массив в JSON файл
        $filename = 'changed_users_' . Carbon::now()->format('Y-m-d_H-i-s') . '.json';
        File::put(storage_path('app/' . $filename), json_encode($changedUsers, JSON_PRETTY_PRINT));

        // Выводим итоговое сообщение
        $this->info("\nВсего пользователей с изменённым parent: $changedCount");
        $this->info("Данные сохранены в файл: $filename");
    }
}
