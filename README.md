# Secure Task List

Laravel and MySQL implementation for Milestone 1: authentication, access control, and database setup.

## Features

- Vue.js frontend components compiled with Laravel Vite.
- Registration and login pages powered by Vue forms.
- Default dashboard at `/dashboard` showing product and task summaries.
- Product management for ecommerce catalog setup:
  - Product SKU, name, description, price, stock, and active status.
  - Product create, list, edit, and delete screens powered by Vue.
- Product comment management at `/product-comments`:
  - Uses hardcoded Laravel Policy authorization instead of database RBAC route permissions.
  - Users can manage their own comments.
  - Admins can manage all comments.
- Password hashing through Laravel's `hashed` cast, using bcrypt by default.
- Secure session login and logout with session regeneration and CSRF protection.
- Two roles:
  - `admin`: can view and manage all task records.
  - `user`: can view and manage only their own task records.
- Admin Role Access UI at `/admin/roles`:
  - Create custom user types.
  - Assign users to roles.
  - Toggle access to product and task routes such as view, create, update, and delete.
- MySQL-backed Eloquent models for users, sessions, products, and tasks.
- Admin-only user overview at `/admin/users`.

## Local Setup

Create the database:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS secure_login_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Run migrations and seed accounts:

```powershell
php artisan migrate:fresh --seed
```

Start the app with HTTPS through XAMPP Apache:

```text
https://localhost/login
```

The local certificate is self-signed, so your browser may show a warning. Continue to localhost for development use.

For HTTP-only fallback with Laravel's built-in server:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Build the Vue frontend:

```powershell
npm install
npm run build
```

Open:

```text
https://localhost/login
```

After login, the default page is:

```text
https://localhost/dashboard
```

After logging in as admin, open:

```text
https://localhost/admin/roles
```

Product management:

```text
https://localhost/products
```

Product comment management:

```text
https://localhost/product-comments
```

## Seeded Accounts

```text
Admin: admin@example.com / password123
User:  user@example.com / password
```

## Tests

```powershell
php artisan test
```
