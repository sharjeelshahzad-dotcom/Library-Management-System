# Library Management System

Laravel 12 based library management system with authentication, role-based access, books, members, issue/return workflow, due dates, overdue tracking, and AJAX book search.

## Roles and logins

All seeded users use password `password`.

- Admin: `admin@library.test`
- Librarian: `librarian@library.test`
- Member: `member@library.test`

## Quick run

The checked-in local `.env` is configured for SQLite so the demo can run immediately.

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

## MySQL setup

Create a MySQL database named `library_management_system`, copy `.env.mysql.example` values into `.env`, set your local MySQL password, then run:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## Included features

- Manual login/logout using Laravel auth sessions.
- Role middleware for `admin`, `librarian`, and `member` routes.
- Admin/Librarian book CRUD with category, ISBN, quantity, and availability.
- Admin/Librarian member management with active/inactive/suspended status.
- Book issue and return workflow with quantity decrement/increment.
- Borrow transaction records with issue date, due date, return date, and status.
- Overdue detection for unreturned books past due date.
- Member-only borrowing history.
- Bootstrap 5 responsive UI plus jQuery AJAX book search.
