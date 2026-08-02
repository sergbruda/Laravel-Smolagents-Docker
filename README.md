Laravel + Smolagents + Docker
Полноценный веб-проект на Laravel с интеграцией AI-агентов (Smolagents) и полной Docker-инфраструктурой.
🚀 Технологии
Laravel 11 — PHP-фреймворк для бэкенда
Smolagents — Python-фреймворк для AI-агентов
Docker & Docker Compose — контейнеризация всего стека
PostgreSQL — основная база данных
Redis — кэш и очереди
Ollama — локальные LLM-модели
Meilisearch — полнотекстовый поиск
Nginx — веб-сервер
📁 Структура проекта
plain
.
├── agent/                  # AI-агент на Python (Smolagents)
│   ├── agent.py            # Основной код агента
│   └── requirements.txt    # Python-зависимости
├── app/                    # Laravel: контроллеры, модели
├── bootstrap/              # Laravel: автозагрузка
├── config/                 # Laravel: конфигурация
├── database/               # Laravel: миграции и сиды
├── docker/                 # Docker-конфиги
│   ├── nginx/
│   ├── php/
│   └── python/
├── docs/                   # Документация
├── public/                 # Document root
├── resources/              # Views, assets
├── routes/                 # Laravel: маршруты
├── storage/                # Логи, кэш, загрузки
├── tests/                  # Тесты
├── docker-compose.yml      # Оркестрация контейнеров
├── Dockerfile              # Сборка PHP-контейнера
└── composer.json           # PHP-зависимости
⚙️ Требования
Docker Engine 24+
Docker Compose v2+
8 GB RAM (для Ollama)
~10 GB свободного места
🛠️ Установка
1. Клонирование
bash
git clone https://github.com/sergbruda/Laravel-Smolagents-Docker.git
cd Laravel-Smolagents-Docker
2. Переменные окружения
bash
cp .env.example .env
Отредактируйте .env под себя:
env
APP_NAME="AI Project"
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret

REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

OLLAMA_HOST=http://ollama:11434
3. Запуск Docker
bash
docker compose up -d --build
4. Инициализация Laravel
bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link
🐳 Сервисы
Таблица
Сервис	URL	Описание
Laravel App	http://localhost	Основное приложение
AI Agent	http://localhost:8000	Smolagents API
Ollama	http://localhost:11434	LLM API
Meilisearch	http://localhost:7700	Поисковый движок
PostgreSQL	localhost:5432	База данных
Redis	localhost:6379	Кэш/очереди
🤖 Использование AI-агента
Прямой запрос к агенту
bash
curl -X POST http://localhost:8000/run \
  -H "Content-Type: application/json" \
  -d '{"prompt":"Суммируй заметку: купить молоко"}'
Из Laravel
php
use Illuminate\Support\Facades\Http;

$response = Http::post('http://agent:8000/run', [
    'prompt' => 'Проанализируй текст: ...'
]);

$result = $response->json();
📋 Полезные команды
bash
# Просмотр логов
docker compose logs -f app
docker compose logs -f agent

# Выполнить artisan-команду
docker compose exec app php artisan ...

# Зайти в контейнер
docker compose exec app bash
docker compose exec agent bash

# Пересборка
docker compose down
docker compose up -d --build

# Очистка кэша Laravel
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
