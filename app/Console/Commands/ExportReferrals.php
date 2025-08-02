<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportReferrals extends Command
{
    protected $signature = 'app:export-referrals';

    protected $description = "Экспортирует список адресов с рефералами, отсортированный от человека с наибольшим количеством рефералов к наименьшему";

    public function handle(): void
    {
        // Путь к файлу
        $filePath = storage_path('app/blockchain_users.json');

        // Открываем файл для записи
        $file = fopen($filePath, 'w');
        if (!$file) {
            $this->error('Не удалось открыть файл для записи.');
            return;
        }

        // Записываем начало JSON
        fwrite($file, '[');

        // Получаем общее количество записей для прогресс-бара
        $totalRecords = DB::table('blockchain')->count();

        // Инициализируем прогресс-бар
        $bar = $this->output->createProgressBar($totalRecords);
        $bar->start();

        $isFirst = true;

        // Обрабатываем данные порциями (chunk)
        DB::table('blockchain')
            ->select('inviter as upliner', 'user', DB::raw('COUNT(*) as userscounter'))
            ->groupBy('inviter', 'user')
            ->orderByDesc('userscounter')
            ->chunk(5000, function ($users) use ($file, &$isFirst, $bar) {
                foreach ($users as $user) {
                    if (!$isFirst) {
                        fwrite($file, ',');
                    }
                    fwrite($file, json_encode($user));
                    $isFirst = false;

                    // Увеличиваем прогресс-бар
                    $bar->advance();
                }
            });

        // Записываем конец JSON
        fwrite($file, ']');
        fclose($file);

        // Завершаем прогресс-бар
        $bar->finish();

        // Выводим сообщение об успешном завершении
        $this->info("\nЭкспорт завершен. Файл сохранен в: " . $filePath);
    }
}