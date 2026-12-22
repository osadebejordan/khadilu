# Khadilu Phone Hub

Khadilu Phone Hub is an inventory and sales application built with Laravel 13,
Inertia, React, and Vite. The active Laravel application is in this repository.
The older PHP application in `legacy_vanilla/` is not the production target.

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- A database supported by Laravel; SQLite is the development default

## Local development

From the project root:

```sh
composer install
```

Only if `.env` does not already exist, create it and generate its key:

```sh
cp .env.example .env
php artisan key:generate
```

Configure `.env` for your local database, then run:

```sh
php artisan migrate
php artisan db:seed --class=CategoryAndQualitySeeder
php artisan app:provision-admin
npm ci
npm run build
```

Keep `.env` private and do not commit it. Do not regenerate the key for an
existing environment. For local development, run the Laravel server and Vite
in separate terminals:

```sh
php artisan serve
npm run dev
```

`app:provision-admin` prompts for the initial administrator's details in the
terminal and hides password input. It only works before an administrator
account exists. Use a unique password of at least 12 characters.

The default database seeder creates categories and quality options only; it
does not create user accounts.

## Deployment

- Configure the web server document root to this repository's `public/`
  directory. Do not serve the repository root.
- Use production environment settings, including `APP_ENV=production`,
  `APP_DEBUG=false`, a valid private `APP_KEY`, HTTPS, and production database
  credentials.
- Build frontend assets with `npm ci` and `npm run build`.
- Apply reviewed Laravel migrations during deployment. Do not use the legacy
  `setup.sql` as the Laravel schema.
- Provision the first administrator over a trusted server terminal with
  `php artisan app:provision-admin`. Never put the password in a command-line
  argument, source file, or shared chat.
- Establish and test a production backup and restore process before handling
  business data.

The deployment platform and database are not yet documented; confirm their
configuration before launch.

## Legacy application

`legacy_vanilla/` is a separate, older PHP application. Its setup instructions,
database scripts, and reset/backup utilities do not configure the Laravel app.
Do not deploy that directory or use its scripts as part of a Laravel release.
