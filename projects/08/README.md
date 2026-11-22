# 08 — What you are good for next after AI

Naomi PRD: PRD.md. GitHub issue names this folder. Prototype: single HTML page per the PRD, no login, no backend, no auth.

## What is built here

The PRD's "what the real build adds" is what lives in this folder: a Laravel 12
app built from the factory starter kit (`../starter-kit`), not a static page.
The static page stays the design reference; the app is the product.

| Page | Route | What it does |
|---|---|---|
| Landing | `/` | One bruise intake form, the app's identity, and the WorkOS sign-in link |
| Rules | `/rules` | The rule rows the matcher reads (six sample rules + the default row) |
| Sign in | `/login` | WorkOS AuthKit sign-in through the shared Albert Pass application |
| Bruise result | `/bruise/{id}` | The matched rule, the three paths, and the one experiment |
| Dashboard | `/dashboard` | Saved bruises, sprint status, review status |
| Sprint worksheet | `/sprint`, `/sprint/{id}` | Chosen path, decision brief, evidence, weekly experiment, due date |
| PDF export | `/sprint/{id}/pdf` | One-page PDF rendered from the stored sprint fields |
| Review booking | `/reviews` | The pilot slots, capacity check, and Stripe checkout for the $126 review |
| Billing | `/billing` | Current plan, the $49 Sprint and $126 Review plans, the last Stripe receipt |
| Settings | `/settings` | Profile, saved bruises, JSON export, account delete |

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate            # SHARED_DB_ENABLED=false → local SQLite
php artisan db:seed           # rule rows, plan rows, pilot review slots
php artisan serve
```

`php artisan factory:db-status` prints whether the app is connected to the
shared database, which connection it is using, and whether the app's tables
exist.

## Shared database

The app runs against the shared iMac Postgres when `SHARED_DB_ENABLED=true`,
with every table namespaced in its own schema through `DB_SCHEMA=app_08`
(`app_08_users`, `app_08_rules`, `app_08_bruises`, `app_08_paths`,
`app_08_experiments`, `app_08_sprints`, `app_08_review_slots`,
`app_08_reviews`, `app_08_plans`). Apps sharing one database never collide.

Set `SHARED_DB_ENABLED=false` to work offline against SQLite; the app code does
not change. If the database is unreachable the pages still render and say
"database connection unavailable".

## Auth and billing

Sign-in is WorkOS AuthKit using the shared Albert Pass client id and API key,
with this app registering its own redirect URL. Stripe is per-app: `STRIPE_SECRET`,
`STRIPE_PRICE_SPRINT` and `STRIPE_PRICE_REVIEW` are this app's own products, and
the Cashier webhook endpoint is `POST /stripe/webhook`. A recorded Stripe refund
moves the account back to Free and locks the paid features.

Placeholders only — no real keys, secrets or tokens are committed.

## Tests

```bash
php artisan test
```

Covers rule matching (including the default-rule fallback), WorkOS sign-in and
its failure path, Stripe checkout success/failure/refund, sprint gating and PDF
export, review slot capacity, settings export and account delete, and the
connected/disconnected database paths.
