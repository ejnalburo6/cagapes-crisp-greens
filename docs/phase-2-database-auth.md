# Phase 2 — Database and Authentication

## Schema
`database/schema.sql` creates roles, permissions, role_permissions, users, user_roles, and audit_logs using InnoDB, utf8mb4, foreign keys, uniqueness, and operational indexes.

## Initial setup
1. Create an empty MySQL 8.x database matching `DB_DATABASE` in `.env`.
2. Import `database/schema.sql`.
3. Import `database/seed.sql`.
4. Copy `.env.example` to `.env` and configure DB credentials.
5. Enable PHP `pdo_mysql`.
6. Run `php bin/create-admin.php` from the project root to create the first Super Administrator. No default password or administrator is seeded.

## Authentication behavior
- Passwords use `password_hash()` / `password_verify()`.
- Successful login regenerates the session ID.
- Session cookies are HttpOnly and SameSite=Lax; Secure is enabled on HTTPS.
- Failed known-account logins increment a counter and lock the account for 15 minutes after five consecutive failures.
- Authentication and logout are CSRF protected.
- RBAC permissions are loaded into the authenticated session.
- Password change policy is implemented in AuthService and requires the current password.

## Important limitation
Database connectivity and SQL execution must be verified in an environment with MySQL 8.x and PHP `pdo_mysql`. This build environment does not currently provide either the MySQL client/server or the `pdo_mysql` extension, so those tests cannot honestly be marked passed.
