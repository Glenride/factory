# 11 — Skin-in-the-game platform

Naomi PRD: PRD.md. GitHub issue names this folder. The PRD's original prototype sketch was a single static page; the build in this folder replaces it with the real app the PRD asks for.

## What is built here

The PRD's "what the real build adds" is what lives in this folder: a Laravel 12
app built from the factory starter kit (`../starter-kit`), not a static page.
The static page stays the design reference; the app is the product.

Claims carry a stake, a deadline, and a verification method. A league owner or
member resolves a claim, the rule table scores it, `skin_points` moves, and the
leaderboard is recomputed server-side from the stored rows.

| Page | Route | What it does |
|---|---|---|
| Landing | `/` | Public leaderboard preview, the core loop read from `skin_rules`, the seed claims, and the pricing CTA |
| Leaderboard | `/leaderboard` | Points table computed from `skin_points`, filterable by `?league=` and `?status=` |
| Leaderboard export | `/leaderboard/export` | CSV of the current leaderboard query |
| Claim detail | `/claims/{id}` | Status, deadline, verification method, resolutions, and event trail |
| Sign in | `/login`, `/auth/start`, `/authenticate` | WorkOS AuthKit sign-in through the shared Albert Pass application |
| Dashboard | `/dashboard` | My claims, league overview (name, members, next deadline, points), recent resolutions |
| Claim composer | `/claims/create`, `POST /claims` | Claim text, stake, deadline, verification method, evidence note |
| Claim edit/delete | `/claims/{id}/edit`, `PUT /claims/{id}`, `DELETE /claims/{id}` | Claimant edits; delete soft-deletes the claim out of the ledger |
| Resolve | `POST /claims/{id}/resolve` | Owner or member picks Correct / False / Pending / Unresolved and attaches evidence |
| League settings | `/leagues/{slug}` | League name and slug, members, invites, removals |
| Rule editor | `PUT /leagues/{slug}/rules` | Updates the `skin_rules` points for each outcome |
| Monthly report | `/leagues/{slug}/report`, `/leagues/{slug}/report/{id}` | Monthly resolution report stored in `skin_reports`, CSV download |
| Billing | `/billing` | Free / Community $49 / Pilot plans, Stripe Checkout, cancel, billing portal |
| Settings | `/settings` | Profile and WorkOS identity |

Seed data ships in the migrations: the public sample league (`Prism / the Den
Public League`), the four PRD rules (Correct +100, False -100, Pending 0,
Unresolved -50), five claims, and two resolutions. `php artisan migrate` alone
gives the app a working ledger on day one.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate            # SHARED_DB_ENABLED=false → local SQLite
php artisan serve
```

`php artisan factory:db-status` prints whether the app is connected to the
shared database, which connection it is using, and whether the app's tables
exist.

## Shared database

The app runs against the shared iMac Postgres when `SHARED_DB_ENABLED=true`,
with every table namespaced through `DB_SCHEMA=skin_ledger` and the `skin_`
table prefix (`skin_users`, `skin_leagues`, `skin_members`, `skin_rules`,
`skin_claims`, `skin_resolutions`, `skin_points`, `skin_subscriptions`,
`skin_reports`, `skin_claim_events`). Apps sharing one database never collide.

Set `SHARED_DB_ENABLED=false` to work offline against SQLite; the app code does
not change.

## Auth and billing

Sign-in is WorkOS AuthKit using the shared Albert Pass client id and API key —
one WorkOS application for the whole factory, with this app registering only
its own redirect URL. There is no local password. If `WORKOS_CLIENT_ID` is not
set to a real `client_...` value, `/auth/start` returns to the sign-in page with
the exact missing variables named instead of sending the user to WorkOS.

Stripe is per-app: `STRIPE_SECRET`, `STRIPE_KEY`, `STRIPE_WEBHOOK_SECRET`,
`STRIPE_PRICE_COMMUNITY` and `STRIPE_PRICE_PILOT` are this app's own products,
and the Cashier webhook endpoint is `POST /stripe/webhook`. Subscribe opens
Stripe Checkout and records the league as `pending`; the webhook flips it to
`active`. Cancel sets `skin_subscriptions.status` to `cancelled`, makes the
league read-only, and drops the account to Free. Placeholder values keep
checkout off and the billing page says so instead of failing.

Placeholders only — no real keys, secrets or tokens are committed.

## Tests

```bash
php artisan test
```

Covers the seed data and the landing page, the guest → sign-in redirect, the
WorkOS flow and its not-configured failure path, claim create/edit/delete,
resolve scoring against the rule table, the deadline rule, leaderboard sorting
and CSV export, private-league access, invites, removals, rule edits, monthly
reports, and the Stripe subscribe → webhook → cancel lifecycle.
