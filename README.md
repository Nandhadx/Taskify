# Taskify

Taskify is a project-management and team-collaboration web application built with Laravel. It provides role-based workspaces for administrators, managers, and users, along with project tracking, folder and team organization, meetings, visitor management, invitations, notifications, and real-time chat.

<p align="center">
  <img src="public/dist/TEAMLITY FINAL LOGO-01.png" alt="Taskify logo" width="220">
</p>

## Application Preview

<p align="center">
  <img src="public/screenshots/taskify-login.png" alt="Taskify login and registration screen" width="800">
</p>

<p align="center"><strong>Login and Registration</strong></p>

## Table of Contents

- [Application Preview](#application-preview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Roles](#project-roles)
- [Screens and Modules](#screens-and-modules)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [WebSocket Setup](#websocket-setup)
- [Email Configuration](#email-configuration)
- [Testing](#testing)
- [Production Checklist](#production-checklist)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

## Features

- Authentication and separate access areas for admins, managers, and regular users
- Registration and verification workflows
- Project creation, editing, filtering, saving, completion, and status tracking
- Folder-based organization
- Team and team-member management
- Worker invitation and verification codes
- Project and team assignments
- Personal and group chat
- Real-time WebSocket messaging, presence, chat requests, notifications, and image sharing
- Meeting scheduling
- Visitor registration and administration
- Premium plans and premium-user tracking
- Monthly project-completion reporting
- Project counts and status summaries
- Email-based registration and project invitations
- Profile management and image uploads
- Admin notifications and search
- Laravel Telescope integration for application debugging
- Sanctum support for API authentication

## Tech Stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL |
| Frontend | Blade templates, Bootstrap 5, Sass, JavaScript |
| Asset bundling | Vite 5 |
| Authentication | Laravel Auth and Laravel Sanctum |
| Real-time communication | Ratchet and ReactPHP WebSockets |
| HTTP utilities | Guzzle |
| Email | Laravel Mail |
| Debugging | Laravel Telescope |
| Testing | PHPUnit 10 |

## Project Roles

The application uses three primary role types:

- **Admin** - manages projects, folders, teams, workers, visitors, meetings, pricing, profiles, and reports.
- **Manager** - accesses a dedicated manager dashboard and verification workflow.
- **User / Worker** - verifies a worker code, views assigned projects, opens project details, and uses chat.

Role access is applied by `user-access` middleware in the web routes.

## Screens and Modules

### Administrator

- Dashboard and project overview
- Project search and filtering
- Folder and team creation
- Project creation and assignment
- Project status and completion reports
- Saved projects
- Project details
- Group, team, and admin chat
- Meetings
- Visitor management
- Profile management
- Pricing and premium plans
- Notifications

### Manager

- Manager login and verification
- Dedicated manager dashboard

### User / Worker

- Worker login
- Registration-code verification
- User dashboard
- Assigned projects
- Project details
- Personal and group chat

### Visitor

- Visitor login and signup
- Visitor information available to administrators

## Project Structure

```text
app/
  Console/Commands/        Ratchet WebSocket server command
  Http/Controllers/        Admin, user, authentication, chat, and API controllers
  Http/Middleware/         Authentication and role-access middleware
  Mail/                    Registration and project invitation mailables
  Models/                  Eloquent models
  Providers/               Laravel application providers
database/
  factories/               Model factories
  seeders/                 Database seeders
public/
  images/                  Uploaded chat/profile images
  dist/                    Tabler and third-party frontend assets
resources/
  js/                      JavaScript entry points
  sass/                    Stylesheet sources
  views/                   Blade templates
routes/
  web.php                  Role-based application routes
  api.php                  API routes
tests/
  Unit/                    Unit tests
  Feature/                 Feature tests
taskify.sql                Database schema and sample dump
```

## Requirements

Install the following before setup:

- PHP 8.1 or newer
- Composer 2
- Node.js 18 or newer
- npm
- MySQL 5.7+ or MariaDB compatible with the project schema
- A local web server such as Apache, Nginx, Laravel Sail, or `php artisan serve`

Recommended PHP extensions:

- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- PDO MySQL
- Tokenizer
- XML

## Installation

Clone the repository and enter the project directory:

```bash
git clone <YOUR_GITHUB_REPOSITORY_URL>
cd Taskify-main
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create a `.env` file from the template in [Environment Configuration](#environment-configuration), then generate the Laravel application key:

```bash
php artisan key:generate
```

> There is no `.env.example` file in this repository. Use the environment template below and create it yourself before running the application.

## Environment Configuration

Create `.env.example` in the project root with this safe template, then copy it to `.env`:

```dotenv
APP_NAME=Taskify
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskify
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1
```

Update `APP_URL`, database credentials, and mail settings for your local environment. Never commit real credentials or secrets to GitHub.

## Database Setup

This repository includes `taskify.sql`, so a migration-first setup is not required for the supplied database snapshot.

1. Start MySQL.
2. Create a database named `taskify`:

```sql
CREATE DATABASE taskify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Import the supplied SQL file:

```bash
mysql -u root -p taskify < taskify.sql
```

On Windows, you can instead use phpMyAdmin or MySQL Workbench to create `taskify` and import `taskify.sql`.

For a new database, update the `.env` database values to match the database, host, port, and MySQL user you created.

Clear cached configuration after changing environment values:

```bash
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

## Running the Application

Start the Vite development server:

```bash
npm run dev
```

In a second terminal, start Laravel:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

Build assets for production:

```bash
npm run build
```

## WebSocket Setup

Taskify includes a Ratchet WebSocket server on port `8090`.

Start it in a separate terminal:

```bash
php artisan websocket:init
```

Keep this process running while testing real-time chat, online status, chat requests, notifications, and image sharing. The server must be reachable in browsers and allowed through any local firewall or reverse proxy.

## Email Configuration

Project invitations and registration confirmations use Laravel Mail.

You can use Mailtrap or another SMTP provider during development. Set the `MAIL_*` values in `.env`, then test by registering or inviting a worker and checking the mail log or inbox.

For local-only mail testing, use Laravel's log mailer:

```dotenv
MAIL_MAILER=log
```

## Testing

Run the PHPUnit test suite:

```bash
php artisan test
```

Or run PHPUnit directly:

```bash
vendor\bin\phpunit
```

For Laravel code formatting with Pint:

```bash
vendor\bin\pint
```

## Production Checklist

Before deploying:

- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Generate a unique `APP_KEY`
- Set the real production `APP_URL`
- Configure a strong MySQL password and least-privileged database user
- Configure production SMTP credentials
- Back up the database before importing or migrating
- Run `npm run build`
- Run `php artisan optimize`
- Run `php artisan config:cache`
- Run `php artisan route:cache`
- Run `php artisan view:cache`
- Remove development-only Telescope exposure or enable authentication for it
- Serve WebSockets through a supervised process manager or system service
- Configure TLS for Laravel and WebSocket connections
- Review uploads and public storage permissions
- Never commit `.env`, database credentials, or private mail credentials

## Troubleshooting

### Database connection fails

- Confirm MySQL is running.
- Check `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
- Confirm the `taskify` database exists and was imported successfully.
- Run `php artisan config:clear`.

### Assets do not load

- Run `npm install`.
- Start `npm run dev` for development.
- Run `npm run build` for production.
- Confirm `public/build` exists after building.

### WebSocket connection fails

- Start `php artisan websocket:init`.
- Confirm port `8090` is not blocked or already in use.
- Verify that browser code uses the correct WebSocket host and port.
- Check Laravel and server logs for connection errors.

### Mail is not sent

- Verify `MAIL_*` values in `.env`.
- Confirm SMTP credentials and encryption settings.
- Clear the configuration cache after changing mail settings.
- Use `MAIL_MAILER=log` for local debugging.

### Permission or upload errors

On Linux or macOS, grant write access only where required:

```bash
chmod -R ug+rwx storage bootstrap/cache public/images
```

Review ownership rather than granting unrestricted permissions in production.

## Contributing

Contributions are welcome.

1. Fork the repository.
2. Create a focused feature branch.
3. Follow the existing Laravel and Blade structure.
4. Add or update PHPUnit coverage for behavior changes.
5. Run tests and format PHP code.
6. Open a pull request with a clear summary and testing details.

## License

The Composer project metadata declares the project as MIT licensed. If you plan to publish or distribute Taskify, add a root `LICENSE` file containing the full MIT license text and keep the repository metadata consistent.