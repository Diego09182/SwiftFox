# SwiftFox

SwiftFox is a community web application built with Laravel. It provides member profiles, discussion forums, content sharing, club activities, polls, notifications, and a points-based rewards and redemption experience.

The application uses Laravel Blade for its server-rendered pages and Vite to build its frontend assets.

## Features

- **Accounts and profiles** — registration, login, password reset, and profile management.
- **Forum** — publish and search posts, comment, react to posts, and report content.
- **Content sharing** — publish and browse articles, creative works, photos, videos, and files.
- **Community** — create clubs and activities, publish announcements, and view notifications.
- **Polls** — create polls and submit votes, subject to each poll's status and deadline.
- **Rewards** — browse prizes, submit redemption requests, and review redemption history.
- **Administration** — manage users and community content, including reported content and prize redemptions.

## Built With

- [Laravel 10](https://laravel.com/docs/10.x)
- PHP 8.1+
- MySQL by default; SQLite in the test environment
- Laravel Blade, [Vite](https://vite.dev/), and Materialize
- PHPUnit 10 and [Laravel Pint](https://laravel.com/docs/10.x/pint)
- Laravel Echo and Pusher packages for optional broadcasting

## Requirements

- PHP 8.1 or later with the extensions required by Laravel and the selected database driver (for example, `pdo_mysql` for MySQL)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) and npm (the CI workflow uses Node.js 20)
- MySQL or MariaDB for the default local configuration; another Laravel-supported database can be configured as needed
- Git

## Installation

### 1. Get the source and install PHP dependencies

```shell
git clone https://github.com/Diego09182/SwiftFox.git
cd SwiftFox
composer install
```

### 2. Configure the application

Create a local environment file and generate the application key.

PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

macOS/Linux:

```shell
cp .env.example .env
php artisan key:generate
```

Create a database, then update the database values in `.env`. For MySQL, for example:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=swiftfox
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

The database must exist before running migrations, and the configured database user must have permission to create and modify tables.

### 3. Run database migrations

```shell
php artisan migrate
```

The repository does not currently include demo users or default seed data. Register an account through the application after starting it.

> **Warning:** `php artisan migrate:fresh` drops all existing tables before migrating. Use it only with a disposable development or test database.

### 4. Install frontend dependencies and start the application

```shell
npm ci
npm run dev
```

Keep the Vite development process running. In a separate terminal, start Laravel:

```shell
php artisan serve
```

Visit [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Frontend Build

For production assets, or to verify the production build locally, run:

```shell
npm run build
```

Vite writes the compiled assets to `public/build`.

## Optional Services

- **Mail:** `.env.example` uses the `log` mailer. In local development, messages are written to the application log. Configure `MAIL_*` for a mail provider to deliver password-reset and other email messages.
- **Broadcasting:** Pusher is optional. Configure `BROADCAST_DRIVER`, `PUSHER_*`, and the corresponding `VITE_PUSHER_*` values to enable Pusher broadcasting. The default log driver does not require a Pusher account.
- **Queues:** `.env.example` configures the database queue. If the application has queued jobs to process, run a worker:

  ```shell
  php artisan queue:work
  ```

- **File storage:** The storage disk is controlled by `FILESYSTEM_DISK`. If locally stored files need to be served through `public/storage`, create the symbolic link:

  ```shell
  php artisan storage:link
  ```

  Ensure the web server has the necessary access to the configured storage paths.

## Testing

The `.env.testing` configuration uses an in-memory SQLite database. Run the PHPUnit suite with:

```shell
php artisan test
```

Check PHP formatting with:

```shell
vendor/bin/pint --test
```

To generate a Clover coverage report, install and enable Xdebug or another coverage driver supported by PHPUnit, then run:

```shell
php artisan test --coverage-clover=coverage.xml --colors=always
```

Without a coverage driver, tests can still run with `php artisan test`, but a coverage report cannot be generated.

## Continuous Integration

The GitHub Actions workflow in [`.github/workflows/ci.yml`](.github/workflows/ci.yml) runs on pushes and pull requests. It tests PHP 8.2 and 8.3, installs PHP and Node.js dependencies, prepares the testing environment, clears Laravel's caches, recreates the test database, checks PHP formatting, builds the frontend, and runs tests with coverage. The PHP 8.2 job uploads `coverage.xml`.

## Project Structure

```text
app/                  Application code: controllers, models, middleware, policies, and services
database/migrations/  Database schema migrations
database/seeders/     Database seeders
resources/views/      Blade templates and shared view components
resources/js/         Frontend JavaScript
resources/css/        Frontend stylesheets
routes/web.php        Web routes
routes/api.php        API and broadcasting authorization routes
tests/                PHPUnit unit and feature tests
```

## Contributing

Contributions are welcome. Before opening a pull request, run the test suite and the PHP style check. For larger changes, open an issue first to discuss the proposed approach.

## Security Vulnerabilities

Please report security vulnerabilities privately through GitHub's security reporting feature for this repository when it is available. Avoid posting vulnerability details in public issues.

## License

The project metadata declares the MIT license. The repository does not currently include a separate `LICENSE` file.

## Laravel Documentation

For framework-specific guidance, see the [Laravel 10 documentation](https://laravel.com/docs/10.x), including its sections on [installation](https://laravel.com/docs/10.x/installation), [deployment](https://laravel.com/docs/10.x/deployment), and [testing](https://laravel.com/docs/10.x/testing).
