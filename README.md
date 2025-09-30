# BPM — Laravel Web CRUD Backend (no API)

Drop this into a **fresh Laravel 12.x** project.
Contains **web controllers + Blade views**, services, models, migrations, seeders, routes.

## Install
```bash
cp -R bpm-laravel-web/* /path/to/app

# ENV and key
cp .env.example .env
php artisan key:generate

# Migrate + seed
php artisan migrate --seed

# Run dev server
php artisan serve
```

## What's inside
- Entities: Categories, Products (+attributes), Orders, Services (+requests), Offices, Partners, Certificates, Posts (+categories), Contact requests.
- Web CRUD controllers that render Blade views.
- Services: MetalCalculatorService, OrderService, ContactService.
- Seeders for base catalog and demo data.
- Minimal Blade layout and resource views for all CRUDs.

> Authentication + RBAC not included. Protect routes as needed.
