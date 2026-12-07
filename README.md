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
| GET    | `/products`      | `/api/products`      | Список товарів      |
| GET    | `/products/{id}` | `/api/products/{id}` | Один товар          |
| POST   | `/products`      | `/api/products`      | Створити товар      |
| PATCH  | `/products/{id}` | `/api/products/{id}` | Оновити товар       |
| DELETE | `/products/{id}` | `/api/products/{id}` | Видалити товар      |

Приклад тіла для POST:

```json
{"name": "Mouse", "description": "USB mouse", "price": 500}
```
