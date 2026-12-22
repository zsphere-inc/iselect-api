# iSelect API

Laravel backend project for iSelect, a one-stop insurance platform.

## Requirements

- PHP 8.3 or newer, with the extensions required by Composer dependencies.
- Composer 2.
- Node.js 22.12 or newer and npm for the Vite assets.
- Git and access to this repository.
- SQLite with the PHP PDO SQLite extension for the default database setup, or MySQL/MariaDB with the PHP PDO MySQL extension.

The project uses Laravel 13. Run all installation commands from the project root unless stated otherwise.

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/zsphere-inc/iselect-api.git
cd iselect-api
```

If you already have the project locally, open a terminal in its directory.

### 2. Install PHP dependencies

```bash
composer install
composer check-platform-reqs
```

### 3. Configure the environment

Copy the example configuration if you do not already have a `.env` file:

```bash
cp .env.example .env
```

On Windows Command Prompt, use `copy .env.example .env` instead.

Update these values in `.env`:

```dotenv
APP_NAME="iSelect API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Set up the database

Choose one database option before running the migrations.

**Option A: SQLite (default)**

Keep `DB_CONNECTION=sqlite` in `.env`, then create the database file if it does not exist:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

**Option B: MySQL or MariaDB**

Create an empty database named `iselect_api` using your database client. Configure `.env` with your local database credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iselect_api
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

After configuring either database, run:

```bash
php artisan config:clear
php artisan migrate
```

Migrations create the application tables, including those used by database sessions, cache, and queues.

### 5. Install and build assets

```bash
npm install
npm run build
```

### 6. Start the application

```bash
composer run dev
```

This starts the PHP server, queue listener, log viewer, and Vite. Open [http://localhost:8000](http://localhost:8000) and press `Ctrl+C` in the terminal to stop development.

To run only the PHP server after building assets:

```bash
php artisan serve
```

If running only the PHP server, start `php artisan queue:work` in a separate terminal when you need to process queued jobs.

## Tests

```bash
composer run test
```

## Common setup issues

- **Missing PHP extension:** install or enable the extension reported by `composer check-platform-reqs`, then rerun `composer install`.
- **Database connection error:** confirm your `.env` database settings and that MySQL/MariaDB is running, or that the SQLite file exists. Run `php artisan config:clear` after changing settings.
- **Missing application key:** run `php artisan key:generate` during the initial setup.
- **Vite manifest not found:** run `npm install` followed by `npm run build`.
- **Storage permission error:** ensure the user running PHP can write to `storage` and `bootstrap/cache`.

Email uses the `log` mailer by default, so local email output appears in `storage/logs/laravel.log`. Configure the mail settings in `.env` to use an actual mail server.
