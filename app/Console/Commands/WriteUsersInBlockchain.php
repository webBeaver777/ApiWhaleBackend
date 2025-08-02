<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class WriteUsersInBlockchain extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:write-users-in-blockchain';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Добавление пользователей в БД';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Укажите путь к папке с JSON-файлами
        $directoryPath = storage_path('app/public/blockchain');

        // Проверка существования директории
        if (!File::exists($directoryPath)) {
            Log::error('Директория не существует: ' . $directoryPath);
            $this->error('Директория не существует: ' . $directoryPath);
            return; // Выход из метода, если директория не существует
        }

        $jsonFiles = File::files($directoryPath); // Получаем все файлы в папке

        $this->info('Начало обработки JSON-файлов в директории blockchain');

        // Массив для накопления всех данных пользователей
        $allUsersData = [];

        foreach ($jsonFiles as $file) {
            $content = File::get($file); // Чтение содержимого файла
            $data = json_decode($content, true); // Парсинг JSON

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Ошибка декодирования JSON в файле: ' . $file->getFilename());
                $this->error('Ошибка декодирования JSON в файле: ' . $file->getFilename());
                continue; // Пропускаем файл с ошибкой
            }

            if (isset($data['users']) && is_array($data['users'])) {
                foreach ($data['users'] as $item) {
                    if (isset($item['user'], $item['inviter'], $item['hash'])) {
                        $allUsersData[] = [
                            'user' => $item['user'],
                            'inviter' => $item['inviter'],
                            'hash' => $item['hash'],
                        ];
                    } else {
                        Log::warning('Отсутствуют ключи в объекте пользователя в файле: ' . $file->getFilename());
                    }
                }
            } else {
                Log::warning('Пользователи не найдены в файле: ' . $file->getFilename());
                $this->warn('Пользователи не найдены в файле: ' . $file->getFilename());
            }

            Log::info('Успешно обработан файл: ' . $file->getFilename());
            $this->line('Успешно обработан файл: ' . $file->getFilename());
        }

        // Разбиваем все данные на батчи и вставляем по частям
        $batchSize = 500; // Укажите размер батча
        $batches = array_chunk($allUsersData, $batchSize);

        foreach ($batches as $batch) {
            try {
                DB::table('blockchain')->insert($batch);
            } catch (QueryException $e) {
                Log::error('Ошибка запроса: ' . $e->getMessage());
                $this->error('Ошибка запроса: ' . $e->getMessage());
            }
        }

        $this->info('Обработка JSON-файлов в директории blockchain завершена');
    }
}
