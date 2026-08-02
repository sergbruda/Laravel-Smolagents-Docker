🌧️ Погодник (Weathered Notes)
Тот самый блокнот, который прошел через ад Docker, Firewal, JavaScript и вышел на уровень Enterprise.

«Погодник» — это персональная система управления заметками с интегрированным метео-дашбордом, геймификацией и канбан-доской. Проект спроектирован с упором на отказоустойчивость, безопасность и правильную изоляцию инфраструктуры в Docker.

✨ Ключевые фичи
Погода и аналитика: Текущая погода, почасовой график (Chart.js) и прогноз на 5 дней. Эффекты погоды на Canvas (снег).
WYSIWYG без боли: Интеграция Quill-редактора (Bold, Italic, Underline), безопасно изолированная от Livewire (без риска сломать DOM через кавычки).
Канбан-доска (Bulk Sync): Полноценный Drag&Drop. Порядок карточек сохраняется через паттерн массовой синхронизации (решает проблему race conditions при работе в нескольких вкладках).
Event-Driven Геймификация: Система уровней и XP (с формулой на корнях). Обновление прогресс-бара происходит через легкое JSON-API по событиям, без бесконечного Livewire Polling.
Мгновенный поиск: Опечаткоустойчивый поиск через Meilisearch + мгновенный клиентский фильтр в Канбане (Alpine.js).
Мониторинг: Полный стек наблюдаемости: Prometheus + Grafana + cAdvisor.
🛠 Архитектура и Стек
Backend & Frontend
PHP 8.2 / Laravel 12 (Чистая архитектура, Form Requests, Eloquent Scopes)
Livewire v3 (Только для бизнес-логики, без тяжелого поллинга)
Alpine.js & Tailwind CSS (Реактивность UI)
Quill WYSIWYG (Безопасная интеграция через Hidden Inputs)
Данные
MariaDB 10.11 (Основное хранилище)
Redis (Сессии, кэш, Queue драйвер с appendonly)
Meilisearch (Полнотекстовый поиск)
Инфраструктура (Docker Compose)
Nginx (Reverse-proxy)
Portainer & Adminer (Управление)
Fail2ban (Защита от брутфорса, монтирование только jail.d)
ZeroTier (VPN для доступа к портам мониторинга)
🏗️ Принципы Инфраструктуры
Проект строго разделяет Bind Mounts (для кода и конфигов) и Named Volumes (для данных).

./src/app:/var/www/html — Код (разработчик редактирует на хосте, изменения мгновенно в контейнере).
db-data:/var/lib/mysql — База данных (переживет docker compose down -v).
meilisearch_data:/meili_data — Индексы поиска (без этого тома индексы терялись при рестарте).
redis-data:/data — Кэш и очереди.
⚠️ Извлеченные уроки (Critical Gotchas)
При разработке «Погодника» были решены нестандартные проблемы, типичные для продовой среды:

Ловушка Ларавела (Акцессоры): Нельзя называть метод в модели так же, как колонку в БД (например, public function level()), если внутри нет возврата связи (return $this->belongsTo(...)). Ларавель считает это связью и падает с BadMethodCallException. Правильно: getLevelAttribute().
JS убивает Livewire: Если в Blade вставляешь JS-код со строками, используй одинарные кавычки внутри двойных. Иначе сломается вся страница (ошибка SyntaxError: unexpected token), и Livewire покажет generic : name:null.
Docker Volumes: Никогда не монтируй корневые папки контейнера (типа /etc/fail2ban). Лучше монтируй подпапки (/etc/fail2ban/jail.d), чтобы не затирать заводские конфиги образа.
Кэш Livewire/Blade: Если изменил PHP-код, а на сайте ничего не меняется — спали кэш видов (rm -rf storage/framework/views/*). Если не помогло — принудительно пересоздай контейнер PHP (docker compose up -d --force-recreate web_php), чтобы сбросить OPcache.
Откатывай через Git: Не делай cp file file.backup. Просто делай git log --oneline и git checkout <hash> -- <file>.
🗺️ Roadmap
 Вернуть графики погоды и эффекты (извлечены из Git истории)
 Полноценный Drag & Drop в Канбане (Livewire Sortable -> Bulk Sync)
 Интеграция LLM (Нейросеть для суммаризации заметок)
 Voice Input (Голосовой ввод через Web Speech API -> MinIO)
 Шифрование данных (Encryption на уровне БД)
 CI/CD (GitHub Actions) и подъем NAS/Staging
🚀 Быстрый старт
Клонируйте репозиторий.
Скопируйте переменные окружения:
cp .env.example .env
Заполните секреты в .env (ключи API, пароли БД).
Поднимите инфраструктуру : docker compose up -d
Сгенерируйте ключ приложения и выполните миграции:
docker compose exec web_php php artisan key:generate
docker compose exec web_php php artisan migrate
Сделано с ❤️ и кучей отладки через dd() и tail -f laravel.log.





# Laravel-Smolagents-Docker
