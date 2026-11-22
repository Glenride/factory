# PRD — #09 Effort on purpose, slowness and craft

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static prototype is not shippable as a real app.
Scope is narrowed to a real Laravel app using the factory Laravel starter kit.
The app uses shared Albert Pass WorkOS auth, per-app Stripe billing, and the shared iMac-hosted Postgres database.
Viability: buildable on the decided stack, sellable to Maya for $15, and shippable as a signed-in app with Stripe checkout and database persistence.

Source thesis: "build for things that take effort on purpose (when everything is instant and free, nothing feels earned, people will pay for slowness and craft)"

App: Earned Letter — a slow-craft letter kit for gift-givers and makers.
Problem: Instant digital gifts feel unearned; users pay for a guided, deliberate process that produces a finished handwritten-letter keepsake.
User: Maya, 34, a gift-giver and maker who wants to send a handwritten letter to her mother for a birthday but has lost the habit of slow, tactile craft.
Core loop: create a letter project, record deliberate effort, unlock the paid kit, generate a printable keepsake card.

## Decided stack
- Backend: factory Laravel starter kit.
- Auth: shared Albert Pass WorkOS application, one WorkOS application for all factory apps.
- Billing: Stripe per app, using the starter kit's Stripe integration.
- Database: shared Postgres on the iMac, namespaced by app.
- Hosting: live Laravel app served from the iMac.
- No Cloudflare Pages, Workers, Functions, or D1 are used.

## App pages
- Landing: explains the thesis, shows the sample earned card, links to sign-in, and links to buy the $15 kit.
- Sign-in: redirects to the shared Albert Pass WorkOS application; after callback, the app creates or updates the local user record and opens the dashboard.
- Dashboard/home: shows the user's current letter project, progress badge, minutes spent, checkboxes, purchase status, and buttons to start a project, record effort, buy the kit, or open settings.
- Projects list: lists all saved projects with recipient, status, badge, last updated date, and buttons to open, print, or archive.
- Project detail: shows the recipient, task type, badge, minutes, checkboxes, uploaded letter image, and buttons to edit, save, print, or delete.
- Effort tracker: lets the user enter minutes spent, check three effort boxes, confirm completion, upload a letter photo, and save the submission to the shared database.
- Kit page: after a successful Stripe purchase, shows the guided letter template, materials list, and printable keepsake card layout generated from the saved project.
- Template page: displays the guided letter template with sections for greeting, memory, gratitude, closing, and signature.
- Materials page: lists materials required for the slow-craft kit and lets the user mark each item as gathered.
- Printable card page: renders the earned keepsake card from saved fields and the uploaded letter image; the print button uses browser print.
- Settings/account: shows signed-in email, WorkOS account status, project history, download/print options, and billing status.
- Billing page: shows the $15 one-time Slow Craft Kit, pilot agreement checkbox, Stripe checkout button, and receipt/refund status.
- Checkout success page: confirms Stripe payment, shows the unlocked kit, and links to the printable card.
- Billing history page: lists Stripe purchases, payment status, refund status, and receipt links.
- Rules page: shows the badge rules and sample earned card from seed data.

## Feature behavior
- Start project: clicking "Start project" creates an `earned_letter_projects` row and opens the effort tracker.
- Save effort: clicking "Save effort" writes minutes, checkboxes, confirmation, and image path to `earned_letter_submissions`.
- Badge calculation: the app reads active rows from `earned_letter_rules` and returns the badge matching minutes and checkboxes.
- Upload letter photo: the uploaded image is stored in Laravel app storage on the iMac and linked to the submission.
- Buy kit: clicking "Buy kit" creates a Stripe checkout session for the app's Stripe product.
- Unlock kit: Stripe webhook marks the purchase paid and unlocks the kit, template, materials, and printable card pages.
- Print card: clicking "Print card" opens the printable card page and uses browser print.
- Delete project: clicking "Delete project" removes the project and its submissions from the shared database.
- Archive project: clicking "Archive project" changes status to archived and hides it from the dashboard.
- Mark materials gathered: clicking each material checkbox updates the project's materials status in the database.
- View billing history: clicking "Billing history" reads `earned_letter_purchases` and displays Stripe status.
- Sign pilot agreement: checking the pilot agreement box creates an `earned_letter_pilot_agreements` row before Stripe checkout.

## Data model
All authoritative app data lives in the shared iMac-hosted Postgres database, namespaced by app with the prefix `earned_letter_`.
Uploaded letter images are stored in the Laravel app storage directory on the iMac, not in the database.
The browser may keep a transient form draft, but the app does not rely on localStorage-only persistence.
The app connects to the shared database via env config and can be disconnected from it without losing the app itself.
There is no per-app database.

| Table | Columns | Purpose |
|---|---|---|
| earned_letter_projects | id, user_id, recipient_name, task_type, status, created_at, updated_at | Stores each user's slow-craft letter project. |
| earned_letter_submissions | id, project_id, minutes_spent, checkbox_1, checkbox_2, checkbox_3, confirmed, letter_image_path, created_at | Stores recorded effort and the uploaded letter image path. |
| earned_letter_rules | id, min_minutes, max_minutes, min_checkboxes, badge_label, active | Stores the badge rules used to calculate earned status. |
| earned_letter_samples | id, recipient_name, minutes_spent, checkbox_1, checkbox_2, checkbox_3, badge_label, is_seed | Ships seed sample data for the landing page and tests. |
| earned_letter_purchases | id, user_id, stripe_product_id, stripe_price_id, stripe_payment_id, amount, status, purchased_at | Stores Stripe purchases and unlocks paid features. |
| earned_letter_pilot_agreements | id, user_id, buyer_name, amount, signed_at, status | Stores the pilot agreement required for the first paid test. |
| earned_letter_materials | id, project_id, item_name, gathered, updated_at | Stores the materials checklist for the paid kit. |
| earned_letter_settings | id, app_name, brand_name, theme_json, updated_at | Stores app branding/theme values used by the starter kit. |

Day-one seed data: Maya, 25 minutes, 3 checkboxes, badge: Earned; the four badge rules from the rules table.

## Auth
- Visitors can view the landing page, sample earned card, pricing, and rules.
- Signed-in free users can create a project, record minutes and checkboxes, upload a letter photo, view rules, and see their badge.
- Paying users unlock the guided letter template, materials list, printable keepsake card, and project history.
- Sign-in uses the shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under that one WorkOS application.
- There is no per-app WorkOS application, per-app WorkOS client ID, or per-app WorkOS API key.
- The starter kit handles WorkOS session creation and user lookup; app tables reference the starter-kit user ID.
- Free users cannot access the kit page, template page, materials page, or printable paid card.
- Paying users can access all project pages, billing history, and printable card.
- WorkOS callback URL is env-driven and registered under Albert Pass.
- WorkOS session expiry is handled by the starter kit.

## Billing
- Stripe is per-app: Earned Letter has its own Stripe product, price, and webhook secret.
- Plan: Free — project creation, effort tracking, badge, sample card.
- Plan: Slow Craft Kit — $15 one-time via Stripe.
- Stripe product name: Earned Letter Slow Craft Kit.
- Stripe price: $15 one-time.
- On successful Stripe payment, the webhook creates an `earned_letter_purchases` row, marks the project paid, and unlocks the kit page.
- On refund, the purchase status becomes `refunded`, and paid features are locked.
- On failed payment, the purchase status becomes `failed`, and paid features remain locked.
- The billing page requires the pilot agreement checkbox before Stripe checkout for the first paid test.
- Stripe checkout is handled by the starter kit; the app stores Stripe product/price IDs in env config.
- Stripe webhook secret is per-app and configured in env.
- Billing history reads from `earned_letter_purchases` and shows Stripe payment status.
- Stripe receipts are linked from the billing history page.

## Hosting
- The app runs live on the iMac as a Laravel application served by nginx.
- The live URL is env-driven through `APP_URL`; no hard-coded URLs are used.
- The app connects to the shared iMac-hosted Postgres database through env config: `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- The shared database is on the same iMac as the app.
- Uploaded files are stored in the Laravel app storage directory on the iMac.
- WorkOS callback URL and Stripe webhook URL are configured per app in env.
- WorkOS credentials come from the shared Albert Pass starter-kit configuration.
- Disconnecting the app from the shared database stops the app from using that data, but the app itself remains installed and runnable.
- The app can be restarted on the iMac without recreating the shared database.

## What the real build adds
- Real accounts through shared Albert Pass WorkOS instead of a static page.
- Stripe billing and purchase unlocking instead of a proposal-only prototype.
- Shared Postgres persistence instead of localStorage-only state.
- Server-side badge calculation from rule tables instead of hardcoded page logic.
- Uploaded letter image storage and printable keepsake card generation.
- Dashboard, projects list, settings, billing, and project history pages.
- Pilot agreement capture tied to the first paid test.
- Stripe webhook handling for paid, refunded, and failed payments.
- Env-driven app URL, database connection, Stripe IDs, and WorkOS callback.
- Branding applied through the starter kit theme config.

## Non-goals
- No localStorage-only persistence.
- No static demo with no server.
- No per-app WorkOS application.
- No Cloudflare Pages, Workers, Functions, or D1.
- No AI assistance.
- No social sharing.
- No marketplace or inventory.
- No mobile app.
- No analytics dashboard.
- No complex gamification.

## Buildable checks
- The starter kit provides Laravel routes, WorkOS auth, Stripe billing, and env config.
- The app adds Laravel migrations for `earned_letter_` tables.
- The app adds controllers for projects, submissions, rules, purchases, and settings.
- The app adds file upload handling for letter images.
- The app adds Stripe webhook handling for purchase status.
- The app adds badge calculation from the rules table.
- The app adds printable card rendering from saved project data.
- The app adds pilot agreement capture before Stripe checkout.
- The app adds project archive and delete actions.
- The app adds billing history display.
- The app adds theme config for branding.
- The app adds env variables for app URL, database, Stripe, and WorkOS callback.

## Security
- WorkOS sessions are handled by the starter kit.
- Stripe webhook signatures are verified using the per-app webhook secret.
- Uploaded images are validated as JPEG/PNG and stored under app storage.
- Project access is restricted to the authenticated user.
- Purchase access is checked against `earned_letter_purchases`.
- Database credentials are env-only.
- No secrets are hard-coded in app code.
- File paths are stored as relative storage paths.

## Error states
- If WorkOS callback fails, the app returns to sign-in with an error message.
- If Stripe checkout fails, the billing page shows retry.
- If Stripe webhook is delayed, the kit remains locked until the webhook arrives.
- If image upload fails, the submission saves without an image and shows an error.
- If database connection fails, the app shows a maintenance message.
- If a project is missing, the dashboard shows "No project yet".
- If a paid user has no submission, the kit page shows "Complete the effort tracker first".
- If a refund occurs, the kit page shows "Payment refunded".

## Testing
- Seed rules and sample data are loaded by migration seeders.
- Badge calculation tests cover all four rule ranges.
- WorkOS callback tests verify user creation and session redirect.
- Stripe webhook tests verify paid, failed, and refunded statuses.
- Upload tests verify image storage and path persistence.
- Access tests verify free users cannot open paid pages.
- Billing tests verify pilot agreement and Stripe checkout links.
- Print tests verify the card page renders saved fields.

## Operations
- The app is deployed as a Laravel project on the iMac.
- The shared Postgres database is accessed by all factory apps.
- App tables are namespaced by app prefix.
- Env config controls app URL, database, Stripe, and WorkOS callback.
- The app can be disconnected from the shared database without deleting app code.
- Branding values are stored in `earned_letter_settings` and applied by the starter kit theme.

## Monetization
- Buyer: Maya, a 34-year-old gift-giver and maker who wants a crafted handwritten-letter keepsake.
- Price: $15 one-time for a slow-craft kit.
- What paying adds beyond the free page: a guided letter template, materials list, and a finished keepsake card layout generated from the saved project.
- First paid test: Maya signs a pilot agreement to pay $15 for the slow-craft kit by Nov 30, 2026.

## Distribution
First channel: D'Vaughn's X/Threads via the bot; first named customer/community: Maya, a 34-year-old gift-giver in the Slow Craft Circle maker community.

## Success check
One named buyer signs a pilot agreement to pay $15 for the slow-craft kit and completes the handwritten-letter task; completion is logged in the app database. Usage counts are secondary.

## Explicit rules / sample data
| Minutes spent | Checkboxes completed | Badge shown |
|---:|---:|---|
| 0–10 | 0 | Not started |
| 10–20 | 1 | Started |
| 20–30 | 2 | Making progress |
| 30+ | 3 | Earned |

Sample data: Maya, 25 minutes, 3 checkboxes, badge: Earned.

## Preproduction branding: Earned Letter
- App name: Earned Letter.
- Logo/mark direction: a pressed wax seal on paper with a small hourglass inside the seal, drawn as a single ink line.
- Color palette: Ink Blue #16324F, Paper Cream #F6F1E7, Rust Red #B4432F, Sage #6D8B74.
- Typography pairing: Fraunces for headings, IBM Plex Sans for UI text.
- Voice/tone: warm, patient, and precise; the app speaks like a craft guide that values deliberate effort.
- Theme config: Ink Blue for primary UI, Paper Cream for background, Rust Red for earned badges, Sage for completed states.
- Logo usage: mark appears in header, printable card, and Stripe checkout button.
- Brand fit: the identity feels tactile, patient, and crafted, not generic SaaS.
- Distinctness: the wax seal/hourglass mark and warm paper palette separate it from other factory apps.
- No image files are required; the brand is specified as theme values.
