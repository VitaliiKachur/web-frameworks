# Сучасні фреймворки вебпрограмування (2026)

Один репозиторій для всіх лабораторних робіт.

- `symfony/` — Symfony 6.4 (`symfony/skeleton`)
- `laravel/` — Laravel 11

## Лабораторна робота №1

### Symfony

```bash
cd symfony
composer install
symfony server:start
```

Тестовий метод: `App\Controller\TestController::test()`, маршрут `GET /test`.

### Laravel

```bash
cd laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
composer run dev
```

Тестовий метод: `App\Http\Controllers\TestController::test()`, маршрут `GET /test` (`routes/web.php`).

## Лабораторна робота №2 — CRUD

`ProductController` у Symfony (`src/Controller/ProductController.php`) та Laravel (`app/Http/Controllers/ProductController.php`, маршрути в `routes/api.php`).

| Метод  | Symfony          | Laravel              | Дія                 |
|--------|------------------|----------------------|---------------------|
| GET    | `/api/products`  | `/api/products`      | Список товарів      |
| GET    | `/api/products/{id}` | `/api/products/{id}` | Один товар          |
| POST   | `/api/products`  | `/api/products`      | Створити товар      |
| PATCH  | `/api/products/{id}` | `/api/products/{id}` | Оновити товар       |
| DELETE | `/api/products/{id}` | `/api/products/{id}` | Видалити товар      |

Приклад тіла для POST:

```json
{"name": "Mouse", "description": "USB mouse", "price": 500}
```

## Лабораторна робота №3 — MySQL, тема 18 «Система страхування»

### База даних

MySQL 9.1, користувач `frameworks`, окрема БД на кожен фреймворк:

```sql
CREATE USER 'frameworks'@'localhost' IDENTIFIED BY '<пароль>';
CREATE DATABASE insurance_symfony CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE insurance_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON insurance_symfony.* TO 'frameworks'@'localhost';
GRANT ALL PRIVILEGES ON insurance_laravel.* TO 'frameworks'@'localhost';
```

Підключення:

- Symfony — `DATABASE_URL` у `symfony/.env.local`:
  `mysql://frameworks:<пароль>@127.0.0.1:3306/insurance_symfony?serverVersion=9.1.0&charset=utf8mb4`
- Laravel — `DB_*` у `laravel/.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=insurance_laravel`).

Міграції:

```bash
cd symfony && php bin/console doctrine:migrations:migrate
cd laravel && php artisan migrate
```

### Таблиці (5 у кожному фреймворку)

| Таблиця | Призначення | Зв'язки |
|---|---|---|
| `client` / `clients` | Клієнти | 1:N → поліси |
| `agent` / `agents` | Страхові агенти | 1:N → поліси (при видаленні агента `agent_id = NULL`) |
| `policy_type` / `policy_types` | Види страхування (авто, здоров'я, майно…) | 1:N → поліси |
| `policy` / `policies` | Поліси страхування | N:1 клієнт, N:1 агент, N:1 вид; 1:N → страхові випадки |
| `insurance_case` / `insurance_cases` | Страхові випадки та виплати | N:1 поліс (видаляються разом з полісом) |

Клієнта або вид страхування, на які посилаються поліси, видалити не можна (відповідь `409`).

### CRUD

Окремий контролер на кожну таблицю:

- Symfony: `src/Controller/<Entity>/<Entity>Controller.php` + `Service`, `Repository`, `Entity`
- Laravel: `app/Http/Controllers/<Model>Controller.php` + `app/Models`, маршрути в `routes/api.php`

| Метод | Маршрут (однаковий для Symfony та Laravel) |
|---|---|
| GET | `/api/clients`, `/api/clients/{id}` |
| POST | `/api/clients` |
| PATCH | `/api/clients/{id}` |
| DELETE | `/api/clients/{id}` |

Так само для `/api/agents`, `/api/policy-types`, `/api/policies`, `/api/insurance-cases`.

Поля в Symfony — camelCase, в Laravel — snake_case. Приклад послідовності запитів (Laravel):

```json
POST /api/clients          {"first_name": "Ivan", "last_name": "Petrenko", "email": "ivan@test.ua", "phone": "+380501112233", "birth_date": "1990-05-12"}
POST /api/agents           {"first_name": "Olena", "last_name": "Shevchenko", "email": "olena@agency.ua"}
POST /api/policy-types     {"name": "Auto", "description": "Car insurance", "base_price": "1500.00"}
POST /api/policies         {"policy_number": "POL-0001", "client_id": 1, "agent_id": 1, "policy_type_id": 1, "start_date": "2026-01-01", "end_date": "2026-12-31", "premium": "1800.00", "coverage_amount": "200000.00"}
POST /api/insurance-cases  {"policy_id": 1, "case_date": "2026-06-15", "description": "Car accident", "claim_amount": "35000.00"}
PATCH /api/insurance-cases/1  {"status": "paid", "payout_amount": "30000.00"}
```

Для Symfony ті самі запити з полями `firstName`, `lastName`, `birthDate`, `basePrice`, `policyNumber`, `clientId`, `agentId`, `policyTypeId`, `startDate`, `endDate`, `coverageAmount`, `policyId`, `caseDate`, `claimAmount`, `payoutAmount`.

## Лабораторна робота №4 — фільтрація та пагінація

Фільтрація по кожному полю всіх 5 сутностей і пагінація в списках (`GET /api/<сутність>`).

- Symfony: спільна логіка в `src/Repository/BaseRepository.php`, список полів — константа `FIELDS` у кожному репозиторії.
- Laravel: спільна логіка в `app/Http/Controllers/Controller.php`, список полів — константа `FIELDS` у кожній моделі.

### Типи фільтрів

| Тип | Поля | Приклад |
|---|---|---|
| Точний збіг | `id`, зовнішні ключі, `status` | `?status=active`, `?clientId=4` |
| Частковий збіг (LIKE, без урахування регістру) | текстові поля | `?firstName=iv`, `?email=client1` |
| Діапазон (`gte` — від, `lte` — до) або точне значення | дати, суми | `?premium[gte]=1000&premium[lte]=2000`, `?birthDate[gte]=1990-01-01` |

Фільтри можна комбінувати: `?status=active&agentId=2&premium[lte]=2000`.

### Пагінація

- `page` — номер сторінки (за замовчуванням 1)
- `itemsPerPage` — кількість елементів на сторінці (за замовчуванням 10, максимум 100)

```
GET /api/clients?itemsPerPage=5&page=2
```

```json
{
  "data": [ ... ],
  "pagination": {"page": 2, "itemsPerPage": 5, "totalItems": 15, "totalPages": 3}
}
```

Некоректні `page` / `itemsPerPage` (0, текст) або значення фільтра — відповідь `400`.

### Поля для фільтрації

| Сутність | Symfony | Laravel |
|---|---|---|
| clients | `id`, `firstName`, `lastName`, `email`, `phone`, `birthDate` | `id`, `first_name`, `last_name`, `email`, `phone`, `birth_date` |
| agents | `id`, `firstName`, `lastName`, `email`, `phone` | `id`, `first_name`, `last_name`, `email`, `phone` |
| policy-types | `id`, `name`, `description`, `basePrice` | `id`, `name`, `description`, `base_price` |
| policies | `id`, `policyNumber`, `clientId`, `agentId`, `policyTypeId`, `startDate`, `endDate`, `premium`, `coverageAmount`, `status` | `id`, `policy_number`, `client_id`, `agent_id`, `policy_type_id`, `start_date`, `end_date`, `premium`, `coverage_amount`, `status` |
| insurance-cases | `id`, `policyId`, `caseDate`, `description`, `claimAmount`, `payoutAmount`, `status` | `id`, `policy_id`, `case_date`, `description`, `claim_amount`, `payout_amount`, `status` |

## Лабораторна робота №5 — JWT, ролі та контроль доступу

### Автентифікація (JWT)

| | Symfony (`lexik/jwt-authentication-bundle`, RS256) | Laravel (`php-open-source-saver/jwt-auth`, HS256) |
|---|---|---|
| Реєстрація (роль Client) | `POST /api/registration` `{"email", "password"}` | `POST /api/register` `{"name", "email", "password"}` |
| Вхід → `{"token": "..."}` | `POST /api/login_check` `{"email", "password"}` | `POST /api/login` `{"email", "password"}` |
| Поточний користувач | `GET /api/me` | `GET /api/me` |
| Оновити токен / вийти | — | `POST /api/refresh`, `POST /api/logout` |

Усі інші запити до `/api/*` — із заголовком `Authorization: Bearer <token>`. Без токена або з недійсним токеном — `401`, без потрібної ролі — `403`.

> Лабораторна №2: у Symfony маршрути `ProductController` перенесено під `/api/products`, щоб вони теж були захищені JWT.

### Ролі

Три рівні доступу з ієрархією: **Admin > Manager > Client** (вища роль має всі права нижчих).

- Symfony: `ROLE_CLIENT`, `ROLE_MANAGER`, `ROLE_ADMIN` — `role_hierarchy` у `config/packages/security.yaml`, перевірка `#[IsGranted(User::ROLE_...)]` на кожному методі контролерів.
- Laravel: колонка `users.role` (`client` / `manager` / `admin`), Gates у `app/Providers/AppServiceProvider.php`, групи маршрутів з `can:client` / `can:manager` / `can:admin` у `routes/api.php`.

### Матриця доступу до CRUD

| Ресурс | Перегляд (GET) | Створення (POST) | Зміна (PATCH) | Видалення (DELETE) |
|---|---|---|---|---|
| products, policy-types | Client | Admin | Admin | Admin |
| agents | Manager | Admin | Admin | Admin |
| clients | Manager | Manager | Manager | Admin |
| policies | Client | Manager | Manager | Admin |
| insurance-cases | Client | Client (подати заяву) | Manager | Admin |
| users | Admin | Admin | Admin (`PATCH /api/users/{id}/role`) | Admin |

### Створення користувачів з роллю

Публічна реєстрація завжди дає роль Client. Менеджера чи адміна створює адмін через `POST /api/users` / `PATCH /api/users/{id}/role` або консольна команда:

```bash
# Symfony
php bin/console app:create-user admin@insurance.ua admin12345 ROLE_ADMIN
# Laravel
php artisan app:create-user admin@insurance.ua admin12345 admin
```

Демо-користувачі (створені в обох проектах):

| Роль | Email | Пароль |
|---|---|---|
| Admin | `admin@insurance.ua` | `admin12345` |
| Manager | `manager@insurance.ua` | `manager12345` |
| Client | `client@insurance.ua` | `client12345` |

### Налаштування після клонування

```bash
# Symfony: ключі JWT (на Windows може знадобитися OPENSSL_CONF=<php>/extras/ssl/openssl.cnf)
php bin/console lexik:jwt:generate-keypair
php bin/console doctrine:migrations:migrate

# Laravel: секрет JWT у .env
php artisan jwt:secret
php artisan migrate
```
