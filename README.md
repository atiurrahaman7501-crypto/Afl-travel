# AFL TRAVEL

Laravel 12 skeleton initialized.

Requirements:
- PHP 8.2+
- MySQL
- Composer
- Tailwind (dev build)

Quick start (local):
1. composer install
2. cp .env.example .env and configure DB
3. php artisan key:generate
4. php artisan migrate
5. npm install && npm run build (to compile Tailwind assets)

Hostinger: compile assets locally or via CI and upload public/ files; ensure PHP 8.2 and MySQL available.
