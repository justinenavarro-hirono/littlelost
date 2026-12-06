# Little Lost Club — Hirono-inspired Laravel 11 clothing store

This ZIP contains only the files you write yourself (an "overlay").
Laravel itself (vendor/, etc.) is installed by Composer.

## Install
1. composer create-project laravel/laravel my-ecommerce
2. cd my-ecommerce
3. Copy everything from this ZIP into my-ecommerce (say "Yes" to replace routes/web.php).
   DO NOT run make:model / make:controller — the files already exist here.
4. php artisan storage:link
5. php artisan migrate
6. php artisan serve
7. Open http://127.0.0.1:8000/admin/products, add categories, then upload your 100+ products.
