# CAGAPE'S CRISP Greens — The Little Backyard Farm

A from-scratch PHP 8.x / MySQL 8.x farm storytelling, e-commerce, and farm-management application.

## Current status
Phase 1 foundation and Phase 2 authentication/database foundation are scaffolded and PHP-linted. Database-backed workflows require a MySQL 8.x server and PHP pdo_mysql extension, which are not available in the build environment.

## Requirements
- PHP 8.2+ (target: PHP 8.x)
- MySQL 8.x / InnoDB
- PHP PDO MySQL extension (`pdo_mysql`)
- Apache with `mod_rewrite`, or equivalent web-server routing
- HTTPS in production

## Local setup
1. Copy `.env.example` to `.env` and set local values.
2. Create the MySQL database specified by `DB_DATABASE`.
3. Configure the web server document root to `public/`.
4. Start a local server for basic route checks: `php -S 127.0.0.1:8000 -t public public/index.php`.

## Security
Never commit `.env`, real credentials, production customer data, or private uploads. Keep private storage outside `public/`.

## Planned phases
See `docs/architecture.md` and `docs/development-plan.md`.

## Phase 2 database and administrator setup
Import `database/schema.sql`, then `database/seed.sql` into a new MySQL 8.x database. Configure `.env`, enable `pdo_mysql`, and run `php bin/create-admin.php` to create the first Super Administrator. See `docs/phase-2-database-auth.md`.

## Phase 3 — Visual design system

The public design foundation is implemented in `public/assets/css/app.css`, with the shared public shell in `resources/views/layouts/public.php`, the homepage composition in `resources/views/pages/home.php`, and the responsive navigation behavior in `public/assets/js/app.js`. See `docs/phase-3-design-system.md` for the visual direction and scope.
