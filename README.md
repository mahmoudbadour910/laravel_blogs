# Laravel Blog Task - Drop-in files

## What is included
This archive contains the core files you need to add to a fresh Laravel project to implement the requested Blog system:
- `app/Models/Blog.php`, `app/Models/Category.php`
- `app/Http/Controllers/Admin/BlogController.php`
- `app/Http/Controllers/Admin/CategoryController.php`
- `app/Http/Controllers/Frontend/BlogController.php`
- `app/Http/Controllers/Frontend/FavoriteController.php`
- `app/Http/Middleware/AdminMiddleware.php`
- `database/migrations/2025_01_01_000001_create_blogs_table.php`
- `database/migrations/2025_01_01_000002_create_categories_table.php`
- `database/migrations/2025_01_01_000003_create_blog_category_table.php`
- `database/migrations/2025_01_01_000004_create_favorites_table.php`
- Blade views under `resources/views/layouts`, `resources/views/admin`, `resources/views/frontend`
- `routes/web.php` (snippet to merge with your project's routes)
- `sql_dump.sql` : SQL dump that creates tables (useful if you prefer importing SQL)
- `README_SETUP.md` : step-by-step setup instructions

## How to install (short)
1. Start with a fresh Laravel project (Laravel 9/10). (composer create-project laravel/laravel blog)
2. Copy the files/folders from this archive into the project (merge with existing).
3. Run:
   ```bash
   php artisan migrate
   php artisan storage:link
   ```
4. Install authentication (recommended: Laravel Breeze):
   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install
   npm install && npm run dev
   php artisan migrate
   ```
5. Create an admin user and mark them as admin (see README_SETUP.md for details).
6. Visit `/admin/blogs` for admin panel and `/` for frontend.

See `README_SETUP.md` for detailed steps and notes about validation, image storage and favorites.

