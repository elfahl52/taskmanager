# Task Manager

A personal task management app built with Laravel. Organize daily work, track progress, and stay consistent with task reminders, a Pomodoro timer, and daily streaks.

## Screenshots

### Tasks

![Task list with search, filters, CSV export, and Pomodoro timer](docs/images/tasks-page.png)

### Dashboard

![Dashboard with task statistics, streak tracking, and upcoming tasks](docs/images/dashboard.png)

## Features

- User registration, login, email verification, password reset, and profile management.
- Create, edit, and delete tasks.
- Quickly toggle tasks between complete and incomplete.
- Filter tasks by status and priority and search by title.
- Sort tasks by priority and due date with pagination.
- Dashboard with task totals, completion rate, upcoming tasks, and overdue tasks.
- Export the authenticated user's tasks as an Arabic-compatible CSV file.
- In-app notifications and daily productivity tips.
- Email reminders for due-soon and overdue tasks.
- Daily email briefing at 7:00 AM with tasks due today, overdue tasks, and yesterday's accomplishments.
- Task authorization to prevent users from viewing or modifying another user's tasks.
- Light and dark modes with automatic system-theme detection and persistent user preference.
- Built-in Pomodoro timer with 25-minute focus and 5-minute break sessions, plus an end-of-session sound.
- Daily streak system based on completed tasks, including current and longest streaks.

## Technologies

- PHP 8.3
- Laravel 13
- SQLite by default for local development
- Tailwind CSS
- Alpine.js
- Vite
- PHPUnit

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- A Laravel-supported database when not using SQLite

## Installation

### 1. Install dependencies

```bash
cd taskmanager
composer install
npm install
```

### 2. Configure the environment

On Command Prompt:

```bash
copy .env.example .env
php artisan key:generate
```

On PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 3. Configure SQLite

Create the SQLite database file:

```powershell
New-Item database\database.sqlite -ItemType File -Force
```

Ensure the following values are set in `.env`:

```dotenv
DB_CONNECTION=sqlite
```

Run the migrations:

```bash
php artisan migrate
```

To use MySQL or PostgreSQL, update the `DB_*` values in `.env` before running the migrations.

### 4. Seed sample data

Create a sample user:

```bash
php artisan db:seed
```

Default credentials:

```text
Email: test@example.com
Password: password
```

> Change the sample credentials before deploying, and do not run seeders in production unless the data is intended.

### 5. Run the application

Start the Laravel server:

```bash
php artisan serve
```

Start Vite in a second terminal:

```bash
npm run dev
```

Open:

```text
http://127.0.0.1:8000
```

Alternatively, start the complete local development environment:

```bash
composer run dev
```

## Email and Scheduled Tasks

The `.env.example` file uses the `log` mailer. In this mode, emails are written to the application log instead of being delivered. Configure an SMTP provider in `.env` to receive real emails:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Set `APP_TIMEZONE` to your location's PHP timezone identifier so scheduled jobs and due-date summaries use the expected local time. The default is `Africa/Cairo`.

Run either email command manually:

```bash
# Daily briefing
php artisan app:send-daily-briefings

# Due-soon and overdue task reminders
php artisan app:send-task-reminders
```

The scheduler runs the morning briefing at 7:00 AM, task reminders at 8:00 AM, and daily tips at 9:00 AM in `APP_TIMEZONE`. Run it locally with:

```bash
php artisan schedule:work
```

For production, configure the server cron to run the scheduler every minute:

```cron
* * * * * cd /path/to/taskmanager && php artisan schedule:run >> /dev/null 2>&1
```

## Useful Commands

```bash
# List routes
php artisan route:list

# List scheduled tasks
php artisan schedule:list

# Run tests
php artisan test

# Inspect Laravel environment settings
php artisan about

# Build frontend assets for production
npm run build

# Format PHP code
vendor/bin/pint
```

## Testing

The project uses PHPUnit. Tests use an in-memory SQLite database.

```bash
php artisan test
```

Run a specific test file or test name:

```bash
php artisan test --filter=AuthenticationTest
php artisan test tests/Feature/Auth/AuthenticationTest.php
```

## Project Structure

```text
app/
├── Console/Commands/     Artisan commands and scheduled reminders
├── Http/Controllers/     HTTP and CRUD logic
├── Http/Requests/        Input validation
├── Mail/                 Mailables
├── Models/               Task and User models and relationships
├── Notifications/        In-app notifications
├── Policies/             Task authorization rules
└── Services/             Daily productivity tip generation

database/
├── factories/            Model factories
├── migrations/           Database schema migrations
└── seeders/              Initial and sample data

resources/views/
├── auth/                 Authentication pages
├── emails/               Task reminder template
├── layouts/              Layout and navigation
├── profile/              Profile pages
├── tasks/                Task pages
└── components/           Reusable Blade components

routes/
├── web.php               Web routes
└── console.php           Scheduled tasks and console commands

tests/
└── Feature/              Application behavior tests

docs/images/              README screenshots
```

## Production Deployment

Before deploying:

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Configure `APP_URL`, database credentials, mail credentials, and queue settings.
3. Store the application key securely.
4. Run migrations:

```bash
php artisan migrate --force
```

5. Build frontend assets:

```bash
npm run build
```

6. Optimize Laravel:

```bash
php artisan optimize
```

7. Ensure the Laravel scheduler and, if configured, the queue worker are running.
