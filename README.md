# Car Rental Fleet CRM

Laravel 12 CRM for managing owners, agreements, vehicles, customers, rentals, payments, inspections, maintenance, invoices, notifications, reports, and client branding.

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Node.js and npm

## Local Setup

1. Install PHP dependencies:

   ```sh
   composer install
   ```

2. Create `.env` from `.env.example`, configure the database, then generate the application key:

   ```sh
   php artisan key:generate
   ```

3. Run database migrations and seed the development roles, permissions, and sample records:

   ```sh
   php artisan migrate
   php artisan db:seed
   ```

4. Install/build frontend assets and link public uploads:

   ```sh
   npm install
   npm run build
   php artisan storage:link
   ```

5. Start the local Laravel server:

   ```sh
   php artisan serve
   ```

## Tests

Run the full automated suite:

```sh
php artisan test
```

## Deployment and Handover

See [docs/DEPLOYMENT-HANDOVER.md](docs/DEPLOYMENT-HANDOVER.md) for staging/production deployment steps, database and upload backups, restore guidance, UAT, rollback, and client handover requirements. Never commit `.env` or share secrets in documentation.
