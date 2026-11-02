# Tampa Auto Broker

Vehicle marketplace for Tampa Auto Broker: browse inventory by make and category, financing and
service pages, a custom vehicle request form, an on-site assistant, and dashboards for admins and dealers.
Laravel 13, Blade, Tailwind, Alpine, GSAP + Lenis, Breeze authentication.

## Requirements

- PHP 8.3+ (pdo_sqlite, mbstring, openssl, fileinfo)
- Composer
- Node.js 20+

## Run locally

```bash
composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # adds admin, sample dealers, makes, categories and 77 vehicles from public/cars
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. Run `npm run dev` in a second terminal for live CSS/JS reloading.

## Logins (from the seeder)

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@tampaautobroker.com | password |
| Dealers | see `database/seeders/CoreSeeder.php` | password |

Change these before going live.

## Tests

```bash
php artisan test
```

## What was restored in Nov 2026

This folder was an upload copy with only the app code and pre-built assets. To make it buildable and
runnable from a fresh clone, these were added back:

- `package.json`, `package-lock.json`, `vite.config.js`, `tailwind.config.js`, `postcss.config.js`
  (`npm run build` produces the same asset files the site already shipped with)
- `composer.lock` (same dependencies as the sister project Ace Collision Experts)
- `.env.example`, `phpunit.xml`, `.editorconfig`, `.gitattributes`
- A test suite (`tests/`): homepage, authentication, profile and password flows

The bundled SQLite database was also missing 7 of its 10 migrations. Run `php artisan migrate --seed` to build it.
