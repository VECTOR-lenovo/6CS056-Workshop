# Training Institute Management System (6CS056)

Laravel project for Workshops 1-3. Each workshop is its own Git branch:

| Branch | What it contains |
|--------|------------------|
| `Workshop1` | Students and Courses CRUD with route closures and plain Blade views |
| `Workshop2` | Same behaviour, refactored to MVC (controllers, form requests, layout, partials) |
| `Workshop3` | REST API (`/api/students`, `/api/courses`) with API resources |

## Setup

Needs PHP 8.3+, Composer, Node.js and MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Open `.env` and set `DB_USERNAME` / `DB_PASSWORD` for your MySQL, then create the
database and migrate:

```sql
CREATE DATABASE WorkshopDB;
```

```bash
php artisan migrate
php artisan serve
```

- Web app: http://127.0.0.1:8000/students and http://127.0.0.1:8000/courses
- API (Workshop3 branch): http://127.0.0.1:8000/api/students

## Switching workshops

```bash
git switch Workshop1
git switch Workshop2
git switch Workshop3
```

## Testing the API

Start the server, then in another terminal:

```bash
bash scripts/test-api.sh
```

Fill in `docs/REPORT-TEMPLATE.md` with your Postman screenshots for the report.
