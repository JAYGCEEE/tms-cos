# Task Management System (TMS)

A Laravel + Vue.js application for managing tasks and users with role-based access control.

## Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Vue 3 + TypeScript
- **Routing:** Inertia.js
- **UI Components:** shadcn/vue (Radix Vue)
- **Styling:** Tailwind CSS
- **Icons:** Lucide Vue
- **Build Tool:** Vite

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm or yarn
- MySQL / SQLite / PostgreSQL

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd tms
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node.js dependencies

```bash
npm install
```

### 4. Environment Setup

Copy the example environment file:

```bash
cp .env.example .env
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tms
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Migrations

```bash
php artisan migrate
```

Or with seeders (creates admin and test users):

```bash
php artisan migrate:fresh --seed
```

### 7. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

## Running the Application

### Development Mode

You need to run both the Laravel server and Vite dev server:

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```

**Terminal 2 - Vite Dev Server (for hot reload):**
```bash
npm run dev
```

Then visit: `http://127.0.0.1:8000`

### Production Mode

Build the assets first:

```bash
npm run build
```

Then run Laravel:

```bash
php artisan serve
```

Or deploy to a web server (Apache/Nginx with IIS).

## Default Users (after seeding)

| Email | Password | Role |
|-------|----------|------|
| admin@example.com | password | Admin |
| test@example.com | password | User |

## Features

### Admin Features
- **User Management:** Create, view, update, delete users
- **Role Assignment:** Assign admin or user roles
- **Task Management:** Create, assign, update, delete tasks

### User Features
- **My Tasks:** View tasks assigned to you
- **Update Status:** Update task status (pending, in progress, completed)

## Project Structure

```
tms/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── TaskController.php      # Admin task management
│   │   │   ├── UserController.php      # Admin user management
│   │   │   └── UserTaskController.php  # User task views
│   │   └── Middleware/
│   │       └── AdminMiddleware.php     # Admin access control
│   └── Models/
│       ├── Task.php
│       └── User.php
├── resources/
│   └── js/
│       ├── components/                 # Vue components
│       │   └── ui/                     # shadcn/vue components
│       ├── layouts/                    # Layout components
│       ├── pages/                      # Inertia pages
│       │   ├── admin/
│       │   │   ├── tasks/              # Admin task pages
│       │   │   └── users/              # Admin user pages
│       │   ├── auth/                   # Authentication pages
│       │   └── user/
│       │       └── tasks/              # User task pages
│       └── types/                      # TypeScript types
├── routes/
│   └── web.php                         # Application routes
└── database/
    ├── migrations/                     # Database migrations
    └── seeders/                        # Database seeders
```

## Useful Commands

```bash
# Clear all caches
php artisan optimize:clear

# Regenerate Wayfinder routes (TypeScript route helpers)
php artisan wayfinder:generate --with-form

# Run tests
php artisan test

# Create a new user via tinker
php artisan tinker
>>> User::factory()->admin()->create(['email' => 'newadmin@example.com'])
```

## Troubleshooting

### 404 Error on Routes
If you're running under a subdirectory (e.g., `/tms`), make sure:
1. `APP_URL` in `.env` is set correctly: `APP_URL=http://127.0.0.1/tms`
2. All frontend links include the subdirectory prefix

### Assets Not Loading
Run `npm run build` to compile assets for production.

### Database Errors
Run migrations: `php artisan migrate:fresh --seed`

## License

This project is open-sourced software.
