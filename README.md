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
