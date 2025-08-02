# ApiWhaleBackend

Backend-сервис для управления пользователями, кошельками и аналитикой в рамках проекта **ApiWhale**.  
Разработан на Laravel 12 с акцентом на чистую архитектуру, REST API и масштабируемость.

## 🚀 Стек технологий

- **PHP 8.3**, **Laravel 12**
- **MySQL / PostgreSQL**
- **REST API** (Laravel API Resources)
- **Docker + Sail-ready**
- **Laravel Scheduler + Jobs**
- **JWT / Passport (опционально)**
- **CI/CD** (GitHub Actions / Laravel Forge)
- **Monitoring / Logs** (Laravel Telescope, custom logging)

## 🧩 Основной функционал

- 🔐 Аутентификация и авторизация пользователей
- 🧠 Команды для обработки данных (`Artisan commands`)
- 💸 Управление кошельками и транзакциями
- 📊 Сравнение и аналитика пользователей (batch-команды)
- 🔁 Интеграция с внешними API (Aiven и др.)
- 🪵 Расширенное логирование и отслеживание событий

## ⚙️ Установка

```bash
git clone https://github.com/webBeaver777/ApiWhaleBackend.git
cd ApiWhaleBackend
cp .env.example .env

# Установить зависимости
composer install

# Генерируем ключ
php artisan key:generate

# Настройка БД
php artisan migrate --seed

# Запуск сервера
php artisan serve
