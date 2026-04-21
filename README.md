# PHP Laravel - Equipment Leasing Platform 

## Features
- Full REST API (Sanctum auth)
- Stripe + PayPal (structure + webhook ready)
- Booking conflict prevention (DB-safe)
- PDF invoices (queued)
- Filament Admin panel
- Jobs & queues

## Setup
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

## Queue
php artisan queue:work

## Admin
php artisan filament:install
