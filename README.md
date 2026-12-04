# BookVerse Pro

BookVerse Pro is a responsive Laravel 12 book discovery and personal reading application.

## Features

- Registration, login, logout, profiles, and password changes
- Suspended-account authentication protection
- Book search, author search, category filtering, sorting, and pagination
- Book details with approved ratings and reviews
- Reading list statuses and page progress
- Favorites
- Review creation, editing, deletion, and moderation
- Administrator dashboard and management for books, categories, users, and reviews

## Technology

- PHP 8.2
- Laravel 12
- Blade
- Bootstrap 5 and custom CSS
- MySQL 8 / MariaDB compatible
- PHPUnit

## Local Setup

Requirements: PHP 8.2+, Composer, Node.js, and XAMPP/MySQL.

```powershell
composer install
cp .env.example .env
php artisan key:generate
```

Create a database named `bookverse_pro`, update `.env`, then run:

```powershell
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Sample Data

Populate the development database with categories, authors, and sample books:

```powershell
php artisan db:seed
```

Create regular and administrator accounts through the application registration flow. Do not store administrator passwords or secrets in source code or seeders.

### Import Google Books

The safe bulk importer searches curated technology and literature subjects and stores real book records in the existing authors, categories, and books tables.

Preview the import without writing records:

```powershell
php artisan books:import-google --limit=500 --per-query=40 --dry-run
```

Run the real import:

```powershell
php artisan books:import-google --limit=500 --per-query=40
```

An optional API key can be set in `.env`:

```text
GOOGLE_BOOKS_API_KEY=
GOOGLE_BOOKS_TIMEOUT=15
GOOGLE_BOOKS_RETRIES=3
GOOGLE_BOOKS_RETRY_DELAY_MS=500
GOOGLE_BOOKS_REQUEST_DELAY_MS=250
```

The importer does not overwrite existing books. It prevents duplicates by Google volume ID and ISBN.

## Testing

Tests use an isolated in-memory SQLite database configured in `phpunit.xml`.

```powershell
php artisan test
```

## Production Deployment

1. Set `APP_ENV=production`, `APP_DEBUG=false`, and a secure `APP_KEY`.
2. Configure the production MySQL database in `.env`.
3. Serve the application over HTTPS.
4. Run `composer install --no-dev --optimize-autoloader`.
5. Run `php artisan migrate --force`.
6. Run `php artisan storage:link`.
7. Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
8. Ensure `storage` and `bootstrap/cache` are writable by the web server.

Never commit `.env`, credentials, private keys, database dumps, or uploaded media.

## GitHub Setup

Create a repository on GitHub, then configure the existing local repository:

```powershell
git remote -v
git remote add origin https://github.com/<username>/<repository>.git
git branch -M main
git push -u origin main
```

If `origin` already exists, update it:

```powershell
git remote set-url origin https://github.com/<username>/<repository>.git
```
