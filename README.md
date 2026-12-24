# InteriorHub

Платформа, где дизайнеры интерьера показывают свои кейсы, а заказчики находят исполнителя по работам, рейтингу и отзывам и договариваются о проекте. Сделано по примеру Behance для рынка Казахстана.

> Учебный проект студентов-практикантов Zerone Technology (онлайн-практика, 4 недели).
> Полное техническое задание: [docs/TZ.md](docs/TZ.md).

---

## Возможности

**MVP**

- Регистрация с подтверждением email, роли «Заказчик», «Дизайнер», «Администратор»
- Портфолио дизайнера и кейсы: галерея, фото «до/после», стиль, тип помещения, площадь, бюджет
- Каталог кейсов и дизайнеров с фильтрами, поиском и сортировкой
- Лайки и избранное
- Заявки дизайнеру, сделки со статусами и переписка в личном кабинете
- Отзывы после завершённой сделки
- Рейтинг дизайнера, топ недели и месяца, «Выбор редакции», бейджи
- Уведомления в личном кабинете и на email
- Админ-панель: модерация, пользователи, жалобы, справочники
- Адаптивная вёрстка (от 360 px)

**Дополнительно**

- Продвижение: поднятие кейса, PRO-аккаунт, реферальная ссылка, кнопки «Поделиться»
- Блог с комментариями
- SEO: ЧПУ, мета-теги, Open Graph, sitemap.xml, Schema.org, посадочные страницы
- Биржа заданий, подборки-мудборды, конкурс месяца

## Стек

| Слой | Технологии |
|---|---|
| Backend | PHP 8.2+, Laravel 11 |
| База данных | MySQL 8 |
| Frontend | Blade, CSS (Grid/Flexbox), JavaScript ES6+, Vite |
| Фоновые задачи | Laravel Queue, Laravel Scheduler |
| Почта (локально) | Mailpit |
| Изображения | Intervention Image (превью в WebP) |
| Окружение | Docker Compose |
| Тесты и качество | PHPUnit / Pest, Laravel Pint, GitHub Actions |

## Быстрый старт (Docker)

**Требования:** Git, Docker и Docker Compose. Node.js 20+ нужен, только если собирать фронтенд вне контейнера.

```bash
# 1. Клонировать репозиторий
git clone https://github.com/artifaxus/conspiracy-theorists-team.git interiorhub
cd interiorhub

# 2. Создать файл окружения
cp .env.example .env

# 3. Поднять контейнеры
docker compose up -d --build

# 4. Установить зависимости и подготовить приложение
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan storage:link
docker compose exec app php artisan migrate --seed

# 5. Собрать фронтенд
docker compose exec app npm install
docker compose exec app npm run build    # или npm run dev для разработки
```

После запуска:

| Сервис | Адрес |
|---|---|
| Сайт | http://localhost:8080 |
| Админ-панель | http://localhost:8080/admin |
| Mailpit (входящие письма) | http://localhost:8025 |
| MySQL | localhost:3306 |

Кроме `app`, `nginx`, `mysql` и `mailpit` поднимаются `queue` (обработчик очереди) и `scheduler` (планировщик). До шага 4 они перезапускаются, потому что ещё нет `vendor/`: это нормально. Порты и UID пользователя в контейнере меняются в `.env` (`APP_PORT`, `FORWARD_DB_PORT`, `DOCKER_UID` и т. д.). На Linux укажите в `DOCKER_UID` и `DOCKER_GID` свои значения из `id -u` и `id -g`, чтобы файлы, созданные в контейнере, принадлежали вам.

## Запуск без Docker

Нужны PHP 8.2+ (расширения `pdo_mysql`, `gd` или `imagick`, `mbstring`, `fileinfo`), Composer, MySQL 8 и Node.js 20+.

```bash
cp .env.example .env            # указать DB_HOST=127.0.0.1 и свои доступы к БД
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install && npm run dev
php artisan serve               # http://127.0.0.1:8000
php artisan queue:work          # в отдельном терминале: отправка писем и уведомлений
php artisan schedule:work       # в отдельном терминале: пересчёт рейтинга и топов
```

## Демо-аккаунты

Создаются командой `php artisan migrate --seed`. Пароль у всех: `password`.

| Роль | Email |
|---|---|
| Администратор | admin@interiorhub.test |
| Дизайнер | designer@interiorhub.test |
| Заказчик | customer@interiorhub.test |

Сидер также создаёт 10 дизайнеров, 30 кейсов, сделки и отзывы для демонстрации.
**На боевом сервере демо-аккаунты удалить или сменить им пароли.**

## Переменные окружения

Основные параметры `.env` (полный список — в `.env.example`):

| Переменная | Назначение | Пример |
|---|---|---|
| `APP_NAME` | Название платформы | `InteriorHub` |
| `APP_URL` | Адрес сайта (нужен для ссылок в письмах и sitemap) | `http://localhost:8080` |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Подключение к MySQL | `mysql`, `interiorhub`, `interiorhub`, `secret` |
| `MAIL_HOST`, `MAIL_PORT` | SMTP-сервер | `mailpit`, `1025` |
| `MAIL_FROM_ADDRESS` | Адрес отправителя | `noreply@interiorhub.test` |
| `QUEUE_CONNECTION` | Драйвер очереди | `database` |
| `FILESYSTEM_DISK` | Диск для загрузок | `public` |
| `RATING_REVIEWS_PRIOR` | Параметр C в формуле рейтинга | `3` |

Файл `.env` не коммитится. Новые переменные добавляйте в `.env.example`.

## Полезные команды

```bash
php artisan migrate:fresh --seed     # пересоздать БД с демо-данными
php artisan test                     # запустить тесты (на SQLite в памяти, рабочую БД не трогают)
./vendor/bin/pint                    # привести код к единому стилю
php artisan rating:recalculate       # пересчитать рейтинг дизайнеров вручную
php artisan tops:recalculate         # пересчитать топ недели и месяца
php artisan sitemap:generate         # сгенерировать sitemap.xml
php artisan user:make-admin {email}  # выдать пользователю роль администратора
```

В Docker команды выполняются через `docker compose exec app ...`.

## Структура проекта

```
interiorhub/
├── app/
│   ├── Console/Commands/      # rating:recalculate, tops:recalculate, sitemap:generate
│   ├── Enums/                 # UserRole, ProjectStatus, DealStatus
│   ├── Http/
│   │   ├── Controllers/       # публичная часть, Account/, Admin/
│   │   ├── Middleware/        # проверка роли, блокировки
│   │   └── Requests/          # валидация форм
│   ├── Models/
│   ├── Notifications/         # уведомления в ЛК и на email
│   ├── Policies/              # права доступа к кейсам, сделкам, отзывам
│   └── Services/              # RatingService, TopService, ImageService
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/               # демо-данные
├── docker/                    # конфиги nginx и php
├── docs/
│   ├── TZ.md                  # техническое задание
│   ├── er-diagram.png         # схема базы данных
│   └── testing/               # тест-план и чек-листы
├── public/
├── resources/
│   ├── views/                 # Blade-шаблоны
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── console.php            # расписание задач
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── docker-compose.yml
└── README.md
```

## Как мы работаем

**Ветки**

- `main` — стабильная версия, только через pull request
- `develop` — интеграция готовых задач
- `feature/<id>-<кратко>` — новая функция, например `feature/DEAL-03-chat`
- `fix/<id>-<кратко>` — исправление бага

**Коммиты** — по [Conventional Commits](https://www.conventionalcommits.org/ru/):

```
feat(deal): добавить отправку вложений в переписке
fix(catalog): фильтр по бюджету не учитывал верхнюю границу
docs: обновить инструкцию по запуску
```

**Pull request**

1. Ветка от `develop`, название с ID требования из ТЗ.
2. В описании: что сделано, как проверить, скриншоты для изменений интерфейса.
3. Минимум одно одобрение от участника команды и зелёный CI (линтер и тесты).
4. После слияния карточка на доске переходит в «Готово».

**Задачи** ведутся в GitHub Projects. Баги заводятся как Issues с метками `bug` и `critical` / `major` / `minor`.

## Команда

| Участник | Направление | GitHub |
|---|---|---|
| — | Тимлид, backend | @— |
| — | Frontend | @— |
| — | UI/UX-дизайн | @— |
| — | QA | @— |
| — | Маркетинг и SEO | @— |

Руководитель практики: — · Наставник от Zerone Technology: —

## Ссылки

- [Техническое задание](docs/TZ.md)
- Макеты в Figma: —
- Доска задач: —
- Тестовый сервер: —

## Лицензия

Учебный проект. Код распространяется по лицензии MIT, если команда и Zerone Technology не договорились об ином.
