# Project Task Manager

A Laravel 10 assignment app for authenticated project and task management.

## Features

- User registration, login, logout, password reset, and profile management with Laravel Breeze.
- Projects belong to users.
- Tasks belong to projects and support `To Do`, `In Progress`, and `Done` statuses.
- Full CRUD for projects and nested tasks.
- Server-side FormRequest validation for required titles and valid task statuses.
- Authorization policies return `403 Forbidden` when a user tries to access another user's project or task.
- Task filtering by status inside each project.
- On-screen completion alert when a task is changed to `Done`.
- Graceful error messages for database write failures.

## Requirements

- PHP 8.1+
- Composer
- Node.js and npm
- MySQL

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `project_task_manager`, or update `.env` with your own database name and credentials.

```bash
php artisan migrate
npm run build
php artisan serve
```

Open the URL shown by `php artisan serve`, then register a user account.

## Testing

The test suite expects a MySQL database named `project_task_manager_test`.

```bash
php artisan test
```

The custom feature tests cover project validation, cross-user `403` access, task filtering, valid status enforcement, and the task completion alert.
