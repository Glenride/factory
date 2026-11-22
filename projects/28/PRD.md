# PRD — #28 Software you actually own

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The thesis is local ownership, while the decided stack is a Laravel web app on the iMac. This PRD narrows the product to a real storefront/license manager that sells one-time starter-pack licenses and pilot sign-ups, stores license records, and serves installer files from iMac storage. Native installers are outside this app’s runtime.

Source thesis: "build for software you actually own (people are exhausted from renting 30 different subscriptions every month, pay once and run it on your own machine is a massive wedge)"

## Decided stack
- Factory Laravel starter kit with WorkOS auth and Stripe billing.
- Shared Albert Pass WorkOS application for sign-in.
- Shared iMac-hosted Postgres database, namespaced by app.
- Stripe products, prices, and webhook secret are per-app.
- Live app URL served from the iMac.
- No per-app WorkOS application, client ID, API key, or database.

## Core loop
- A visitor lands on the ownership pitch and sees the starter pack and pilot offer.
- A visitor signs in through Albert Pass WorkOS.
- A signed-in user opens Stripe checkout for the $99 starter pack or $49 pilot.
- Stripe webhook creates an order, license, and pilot signup in shared Postgres.
- The user receives a license key and tokenized download link for installer files.
- Admin can publish products, upload installer files, revoke licenses, and audit actions.

## App pages
| Page | What it does | How each feature works end to end |
| --- | --- | --- |
| Landing | Presents the ownership thesis, starter pack, pilot offer, and trust signals. | CTA buttons call Laravel routes that create Stripe checkout sessions; product cards read from `ownpack_products`; no local-only persistence. |
| Sign in | Signs users in through the shared Albert Pass WorkOS application. | WorkOS callback redirects to `/auth/callback`; starter kit creates/updates a user; app redirects to dashboard. |
| Dashboard/home | Shows the signed-in user’s licenses, pilot status, downloads, and next actions. | Dashboard queries `ownpack_licenses`, `ownpack_pilot_signups`, and `ownpack_orders` for the current user; download links are generated from license records. |
| Catalog | Lists starter-pack products and pilot offers. | Catalog reads `ownpack_products`; each card shows price, included tools, local-install guarantee, and a buy button that opens Stripe checkout. |
| Product detail | Shows one product’s description, included tools, system requirements, and license terms. | Product page reads `ownpack_products` and `ownpack_product_tools`; buy button creates a Stripe payment intent and redirects to checkout. |
| Checkout | Completes Stripe payment for the selected one-time product. | Starter kit Stripe integration creates a checkout session; Stripe webhook updates `ownpack_orders`; success redirects to license account. |
| Pilot sign-up | Lets a named buyer sign up for the $49 pilot. | Form collects buyer name/email; Stripe checkout charges $49; webhook creates `ownpack_pilot_signups` and a pilot license. |
| License account | Lists paid licenses, license keys, download links, and support notes. | License account queries `ownpack_licenses`; download links are tokenized and served from iMac storage; revoked licenses show status. |
| Download | Serves the installer file for a paid license. | Download route validates license status and token, then streams the installer file from iMac storage. |
| Settings/account | Lets users update profile, view billing history, and sign out. | Profile fields update starter-kit user record; billing history reads `ownpack_orders`; sign-out clears WorkOS session. |
| Billing | Shows Stripe order status, invoices, refunds, and license access. | Billing page reads Stripe order records mirrored in `ownpack_orders`; refund status updates license status through webhook. |
| Admin catalog | Lets D'Vaughn add, edit, publish, and upload starter-pack products. | Admin form writes to `ownpack_products`; file upload stores installer path in shared DB; publish toggles visibility. |
| Admin licenses | Lets D'Vaughn revoke, refund, or reissue licenses. | Admin actions update `ownpack_licenses` status and trigger license email; revoked licenses remove download access. |
| Admin settings | Lets D'Vaughn configure Stripe product IDs, download expiry, and admin email. | Settings form writes to `ownpack_settings`; app reads these values for checkout and download routes. |
| Admin audit | Shows product changes, license revocations, and failed payments. | Audit page reads `ownpack_admin_actions` and `ownpack_license_events`; each row links to the affected product or license. |

## Data model
All persistent app tables live in the shared iMac-hosted Postgres database, namespaced with `ownpack_`. The app connects to the shared database through env config; disconnecting stops pointing at it without losing the app itself. There is no per-app database. Browser stores only transient UI state; product, order, license, pilot, admin, and download data are stored in shared Postgres.

| Table | Purpose | Columns |
| --- | --- | --- |
| `ownpack_products` | Starter-pack and pilot products | id, name, slug, kind, price_cents, description, system_requirements, installer_file_path, license_type, is_published, created_at, updated_at |
| `ownpack_product_tools` | Tool slots included in a product | id, product_id, tool_name, sort_order |
| `ownpack_rules` | Explicit rule table for CTA, pilot, and trust behavior | id, rule_key, rule_value, created_at |
| `ownpack_orders` | Stripe order mirror | id, user_id, product_id, stripe_payment_intent_id, stripe_order_id, amount_cents, status, created_at, updated_at |
| `ownpack_licenses` | One-time license issued after payment | id, user_id, product_id, license_key, status, issued_at, revoked_at, download_token |
| `ownpack_pilot_signups` | Pilot sign-up records | id, user_id, buyer_name, buyer_email, amount_cents, status, stripe_payment_intent_id, created_at |
| `ownpack_downloads` | Tokenized installer download records | id, license_id, token, file_path, created_at, expires_at |
| `ownpack_admin_actions` | Admin catalog/license audit trail | id, admin_user_id, action, target_id, note, created_at |
| `ownpack_license_events` | License status changes and download events | id, license_id, event_type, actor_user_id, created_at |
| `ownpack_user_roles` | App roles for admin access | id, user_id, role, created_at |
| `ownpack_stripe_products` | Stripe product mapping for this app | id, stripe_product_id, stripe_price_id, app_product_id, created_at |
| `ownpack_settings` | App configuration stored in shared DB | id, setting_key, setting_value, updated_at |
| `ownpack_email_templates` | License delivery and download email templates | id, template_key, subject, body, updated_at |

Day-one seed data: `tool_slots` = note-taking, PDF editing, time tracking; `starter_pack_price` = 99; `pilot_price` = 49; `first_named_buyer` = Alex, solo creator. Seed products are inserted into `ownpack_products` and `ownpack_product_tools`; rules are inserted into `ownpack_rules`; Stripe product IDs are inserted into `ownpack_stripe_products`.

## Auth
- Sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its own callback/redirect URL under that one WorkOS application.
- There is no per-app WorkOS application, client ID, or API key.
- Visitors can view landing, catalog, and product detail pages without signing in.
- Signed-in free users can view account status, start pilot checkout, and view license status after payment.
- Paying users can buy starter pack or pilot, receive license keys, download installer files, and view billing history.
- Admin users are identified by the starter-kit admin role and app role check; admin pages require admin role.
- WorkOS session data is handled by the starter kit; app tables reference the starter-kit user ID.

## Billing
- Billing is Stripe, built into the factory Laravel starter kit; Stripe products, prices, and webhook secret are per-app.
- Starter Pack: $99 one-time Stripe product; buyer gets license, download links, and no-subscription guarantee.
- Pilot: $49 one-time Stripe product; buyer gets pilot license and early access.
- On payment success: Stripe webhook creates `ownpack_orders`, issues `ownpack_licenses`, creates `ownpack_pilot_signups` when applicable, and emails download link.
- On cancel/refund: no recurring plan exists; refund or admin cancellation revokes license and removes download access.
- On failed payment: order status is failed, no license is issued, and checkout can be retried.
- Stripe webhook updates order status and license status in shared Postgres.
- Billing page shows Stripe order status, invoice links, refund status, and license access.

## Hosting
- The app runs live on the iMac as a Laravel application served by a live URL.
- The shared Postgres database is on the same iMac and is reached through env config.
- App config uses env variables for database URL, Stripe keys, WorkOS callback URL, app URL, and admin email.
- No hard-coded URLs are used in the app.
- Installer files are stored on iMac storage and served through Laravel download routes.
- Disconnecting the app from the shared database stops data access but does not remove the app code or app files.
- The factory Laravel starter kit handles auth, billing, and database connection setup.

## What the real build adds
- Real WorkOS sign-in instead of static page buttons.
- Stripe checkout and webhook-driven order/license records.
- Shared Postgres catalog, orders, licenses, pilot signups, admin audit trail, and download tokens.
- Admin catalog and license management.
- Tokenized download links for starter-pack installer files.
- Billing history and license status pages.
- Pilot tracking tied to paid Stripe orders, not localStorage.
- Admin audit trail for product changes and license revocations.
- Email templates for license delivery and download links.

## Non-goals
- No native installer runtime.
- No cloud sync.
- No recurring subscription.
- No marketplace with third-party sellers.
- No mobile app.
- No analytics dashboard.
- No chatbot.
- No localStorage-only persistence.
- No per-app WorkOS application.
- No per-app database.
- No dead static demo persistence.

## Measure
- Paid pilot orders.
- Starter pack orders.
- License downloads.
- Admin product updates.
- Failed Stripe payments.
- License revocations.
- Pilot sign-up conversion.
- Starter pack conversion.

## Monetization
- Buyer: Alex, a solo creator/freelancer in the Den.
- Price: $99 starter pack (proposal; unverified).
- What paying adds beyond the free page: actual installers plus a no-subscription guarantee.
- First paid test: Alex signs a pilot for $49 by Dec 1, 2026.

## Success check
One named Den member signs a pilot for $49 by clicking “Sign pilot” and Stripe records a paid pilot order; the app stores `ownpack_pilot_signups` with buyer, amount, and timestamp. Usage counts are secondary only.

## Distribution
- First channel: D'Vaughn's X/Threads via the bot.
- First named community: the Den.

## Explicit rules and seed data
| Rule/seed | Value | App behavior |
| --- | --- | --- |
| CTA rule | “Get the starter pack” | Opens Stripe checkout for the $99 starter-pack product; success creates order and license. |
| Pilot rule | “Sign pilot” | Opens Stripe checkout for the $49 pilot product; success creates pilot signup and pilot license. |
| Trust rule | Local install, no recurring subscription | Landing and product pages show license terms and download links from `ownpack_products`. |
| Persistence rule | No localStorage-only persistence | Orders, licenses, pilot signups, and rules are stored in shared Postgres. |
| Seed rule | `tool_slots` | Seeds `ownpack_product_tools` with note-taking, PDF editing, time tracking. |
| Seed rule | `starter_pack_price` | Seeds Stripe product price at 9900 cents. |
| Seed rule | `pilot_price` | Seeds Stripe pilot product price at 4900 cents. |
| Seed rule | `first_named_buyer` | Seeds pilot signup record for Alex, solo creator. |
| Seed rule | starter pack tools | Seeds product description with three local tools. |
| Seed rule | pilot buyer | Seeds pilot signup status as pending until Stripe payment succeeds. |
| Admin rule | Admin email | Only configured admin user can access admin pages. |
| Download rule | Tokenized download | Download link expires after configured expiry and requires valid license. |
| Refund rule | Stripe refund | Refund revokes license and removes download access. |
| Failed payment rule | Stripe failure | Failed checkout leaves no license and allows retry. |
| Audit rule | Admin action | Every admin change writes to `ownpack_admin_actions`. |

## Preproduction branding: OwnPack
- App name: OwnPack.
- Logo/mark direction: A square keyhole inside a solid box, with a small download arrow cut into the key; the mark reads as “owned software you can take home.”
- Color palette: Ink #121418, Amber #F2B705, Slate #2F4858, Paper #F7F4EF.
- Typography pairing: Space Grotesk for headings, IBM Plex Mono for UI labels and license keys.
- Voice/tone: Direct, plain, ownership-first; it talks like a tool you bought, not a service you rent.
- Brand application: These values are set in the starter kit theme config; no image files are required for the PRD.
- Brand fit: OwnPack looks like a local ownership tool for solo creators, not a generic SaaS dashboard.
