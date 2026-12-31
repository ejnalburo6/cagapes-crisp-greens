# Architecture — CAGAPE'S CRISP Greens

## Architectural direction
Native PHP with a lightweight MVC-inspired structure and no heavyweight backend framework. The public document root is `public/`; application code, configuration, database scripts, logs, and private storage remain outside it.

## Layers
- Controllers: HTTP request orchestration and response selection.
- Services: business workflows (orders, inventory, payments, appointments, reporting, CMS, uploads).
- Repositories: PDO-backed persistence.
- Models: domain data and value objects.
- Middleware: authentication, authorization, CSRF, and request protections.
- Validators: server-side input and state validation.
- Views: escaped presentation templates.
- Routes: explicit method/path-to-controller mapping.

## Cross-cutting decisions
- PDO prepared statements; no SQL concatenation with untrusted values.
- Money stored as `DECIMAL`, never floating point.
- Timestamps stored in UTC and displayed in `Asia/Manila`.
- Checkout, payment reconciliation, and inventory reservations use database transactions.
- Payment state is only confirmed from verified provider events.
- Order, fulfillment, and payment statuses remain independent.
- Public farm address is the exact address supplied in the project brief; coordinates must be geocoded and verified, never guessed.

## Hosting
Target shared PHP/MySQL hosting. Configure the web root to `/public`. If the host cannot change document root, deploy only public assets to its web root and keep application/configuration/private storage in a non-public directory with explicit server protections.
