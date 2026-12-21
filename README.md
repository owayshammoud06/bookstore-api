# Bookstore Management RESTful API

A back-end RESTful API built with **Laravel 12** and **MySQL** to power a university Bookstore platform (serving a Flutter mobile client alongside a Laravel web admin dashboard).

## Tech Stack

- **Back-End:** PHP, Laravel 12
- **Database:** MySQL (Eloquent ORM, Migrations, Factories & Seeders)
- **Authentication:** Laravel Sanctum (Token-based API Auth)
- **API Documentation:** Dedoc Scramble (OpenAPI / Swagger)
- **Tools:** Git, GitHub, Postman

## Database Schema

Normalized relational schema covering 6 core tables:

- `users` (`is_admin` role flag, unique `email` & `phone`)
- `authors` & `categories`
- `books` (composite unique index on `title` + `author_id`, price & stock `quantity`)
- `borrows` & `borrow_items` (tracking borrow dates, payment status, due dates, and return dates)

## Implemented Features

- **Authentication:** Token-based login via Laravel Sanctum (`POST /api/login`).
- **Books, Authors & Categories APIs:** Paginated endpoints (`GET /api/books`, `GET /api/authors`, `GET /api/categories`) with keyword search and query-string preservation.
- **Optimized JSON Responses:** Structured Eloquent API Resources (`BookResource`, `AuthorResource`, `CategoryResource`) using conditional relationship loading (`whenLoaded`) to prevent redundant payloads and N+1 issues.
- **Interactive API Docs:** Auto-generated OpenAPI documentation configured with `dedoc/scramble` and modular Markdown guides in `/documentation`.

## In Progress

- Borrowing workflow endpoints (`BorrowController`, user borrow history)
- Combined mobile home feed endpoint for the Flutter client
- Role-based `AdminMiddleware` and Web Admin Dashboard

## Local Setup

```bash
git clone [https://github.com/owayshammoud06/bookstore-api.git](https://github.com/owayshammoud06/bookstore-api.git)
cd bookstore-api
composer install
cp .env.example .env
php artisan key:generate
# Configure DB_* credentials in .env, then run:
php artisan migrate:fresh --seed
php artisan serve
```
