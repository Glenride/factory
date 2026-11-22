# PRD — #33 Programmatic free tools

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The thesis says 200 tools; the viable first product is one niche tool registry with one calculator, one paid template pack, and one paid rate review.

Viability check:
- Buildable: Laravel starter kit, WorkOS auth, Stripe billing, shared Postgres on iMac.
- Sellable: Maya pays $19 for template pack or $126 for rate review.
- Shippable: user signs in, uses calculator, buys template, books review, sees status.

Source thesis: "build for programmatic free tools instead of blog posts. Spin up 200 tiny, hyper-specific calculators, little apps and templates for one niche, rank them, and turn the traffic straight into conversions."

Problem: Blog posts are slow, weakly targeted, and poor at conversion; Maya needs a fast tool and a paid template/review.

User: Maya, a freelance web developer, 28, pricing a $5,000 client project.

Core loop:
1. Visitor opens a ranked tool.
2. Calculator produces a result.
3. Valid result shows one paid CTA.
4. Stripe payment unlocks template/review.

Scope:
- First release supports one niche: freelance web developers.
- Ships one calculator, one template pack, one rate review, and a tool registry.
- Does not ship 200 tools; registry can add more tool records.

App pages:
| Page | Purpose | End-to-end behavior |
|---|---|---|
| Landing | Public entry point | Shows ranked tool cards, calculator preview, and "Sign in / Buy template" buttons; buttons route to sign-in or billing. |
| Sign-in | WorkOS auth | "Sign in with Albert Pass" button redirects to WorkOS, callback returns to dashboard, session cookie created. |
| Dashboard/home | User workspace | Lists ranked tools, saved calculations, unlocked template pack, review status, and "Add tool" form; each row opens tool or billing. |
| Calculator | Freelancer Hourly Rate Calculator | Fields project value, expenses, target profit, estimated hours; Calculate button stores calculation and shows hourly rate or error; valid result shows "Get pricing template — $19" Stripe checkout button. |
| Tool registry | Rank programmatic tools | Add/edit tool name, intent, conversion, ease; Save updates total score and dashboard ranking; Delete removes tool. |
| Template pack | Paid template delivery | Shows locked state until Stripe order paid; Download buttons serve template files from app storage; "Buy template" opens Stripe Checkout. |
| Rate review | Paid review booking | Shows available slots from review_slots table; user selects slot and pays $126 via Stripe; paid booking appears in dashboard and review queue. |
| Review queue | Admin scheduling | Admin sees paid bookings, updates status to scheduled/completed/cancelled; status updates dashboard and billing history. |
| Settings/account | Account management | Shows WorkOS profile, email, plan status, saved calculations, logout button; logout clears session. |
| Billing | Stripe plans and history | Lists Free, Template Pack, Rate Review plans; Buy buttons create Stripe Checkout; order history shows status; Cancel button refunds pending review. |

Page controls:
- Landing: tool cards, calculator preview, sign-in button, buy template button.
- Sign-in: WorkOS button, callback redirect, error message if auth fails.
- Dashboard: ranked tool list, saved calculations, unlocked template, review status, add tool form.
- Calculator: project value, expenses, target profit, estimated hours, Calculate, result/error, CTA.
- Tool registry: name, slug, intent, conversion, ease, Save, Delete, filter by total score.
- Template pack: locked/unlocked state, Stripe buy button, download buttons, order status.
- Rate review: slot list, select slot, pay button, booking status.
- Review queue: paid bookings, status dropdown, notes, Save status.
- Settings/account: profile email, plan status, saved calculations, logout.
- Billing: plan cards, Stripe checkout, order history, cancel pending review.

Data model:
All persistent app data lives in shared iMac Postgres, namespaced `toolrank_`. Laravel migrations create tables. The app connects via `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`; disconnecting env config stops the app from using the shared database without deleting the app. Browser stores only session cookies and transient form values; no localStorage persistence.

| Table | Purpose | Columns |
|---|---|---|
| toolrank_tools | Stores tool ideas and ranking scores | id, name, slug, intent_score, conversion_score, ease_score, total_score, status, created_at, updated_at |
| toolrank_rank_rules | Stores ranking formula | id, rule_name, formula, active, created_at |
| toolrank_conversion_rules | Stores CTA rules | id, condition, cta_text, price, active, created_at |
| toolrank_calculations | Stores calculator results | id, user_id, project_value, expenses, target_profit, estimated_hours, hourly_rate, valid, created_at |
| toolrank_orders | Stores Stripe purchases | id, user_id, stripe_order_id, product, amount, status, created_at, updated_at |
| toolrank_reviews | Stores rate review bookings | id, user_id, order_id, slot_id, status, scheduled_at, completed_at, notes, created_at |
| toolrank_review_slots | Stores available review slots | id, date, time, status, created_at |
| toolrank_template_downloads | Tracks unlocked template downloads | id, user_id, order_id, file_name, downloaded_at |
| toolrank_settings | Stores app config flags | key, value, updated_at |

Seed data:
- toolrank_tools: four rows from ranking table.
- toolrank_rank_rules: one row `total_score = intent_score + conversion_score + ease_score`.
- toolrank_conversion_rules: one row valid result CTA $19.
- toolrank_calculations: one sample calculation $210/hr.
- toolrank_review_slots: three slots.

Auth:
- Sign-in is through the shared Albert Pass WorkOS application.
- This app registers only its own callback/redirect URL under Albert Pass.
- No per-app WorkOS application, client ID, or API key.
- Visitor: view landing, calculator, public tool cards.
- Signed-in free user: save calculations, add/edit tools, view billing.
- Paying user: unlock template pack, download files, book review, view order history.
- Admin: WorkOS user matching `ADMIN_EMAIL` can manage review slots and statuses.

Billing:
Stripe is per-app: ToolRank has its own Stripe products, prices, and webhook secret.
| Plan | Price | Stripe behavior |
|---|---:|---|
| Free | $0 | No Stripe charge; unlocks saved calculations and tool registry. |
| Template Pack | $19 one-time | Stripe Checkout creates order; webhook marks paid; dashboard unlocks downloads. |
| Rate Review | $126 one-time | Stripe Checkout creates booking; webhook marks paid; review queue shows scheduled booking. |
- On subscribe: Stripe Checkout completes, webhook creates a paid order, and the app grants access immediately.
- On cancel: pending rate reviews can be cancelled from Billing; Stripe issues a refund and order status becomes cancelled.
- On failed payment: Stripe webhook marks order failed, no access is granted, and the Billing page shows an error.
- Stripe webhook events: checkout.completed, payment_intent.succeeded, refund.created.

Hosting:
- App runs live on the iMac as a Laravel app.
- Live URL is set by `APP_URL` env var.
- Shared Postgres database is on the same iMac.
- No Cloudflare Pages, Workers, Functions, or D1.
- Env config: `APP_URL`, `DB_*`, `STRIPE_*`, `WORKOS_*`, `ADMIN_EMAIL`.
- Deploy: run Laravel migrations, seed tables, configure Stripe webhook, register WorkOS callback.

What the real build adds:
- WorkOS sign-in and session-based access.
- Postgres persistence for tools, calculations, orders, reviews, downloads.
- Stripe checkout, webhook handling, order history, paid access gates.
- Template file delivery after payment.
- Rate review booking and admin status updates.
- Ranking dashboard with editable tool scores.
- Billing and account pages.
- Validation and error states for calculator and billing.
- Admin review queue.
- Seed data and rule tables.

Rules and seed data:
Calculation rule: hourly rate = (project value - expenses - target profit) / estimated hours; if estimated hours <= 0, show error and no CTA.
Ranking rule: total score = intent score + conversion score + ease score.
Conversion rule: after valid calculator result, show exactly one CTA: "Get the pricing template — $19"; invalid result shows error and no CTA.
| Tool candidate | Search intent score | Conversion potential score | Ease score | Total |
|---|---:|---:|---:|---:|
| Freelancer Hourly Rate Calculator | 3 | 3 | 3 | 9 |
| Freelancer project pricing template | 2 | 3 | 2 | 7 |
| Freelancer ad revenue estimator | 2 | 2 | 2 | 6 |
| Freelancer shipping cost calculator | 1 | 2 | 2 | 5 |
Sample dataset: project value $5,000, expenses $300, target profit $1,000, estimated hours 20, result $210/hr.
Validation: project value, expenses, target profit, estimated hours must be numeric; estimated hours must be > 0.
Error states: invalid hours, missing fields, Stripe failure, auth failure, no unlocked template.

Monetization:
- Buyer: Maya, a freelance web developer pricing a $5,000 client project.
- Price: $19 for the Freelancer Pricing Template (proposal); $126/hr for a rate review (his First Build rate).
- What paying adds beyond the free page: the full template pack plus D'Vaughn's review of their rate.
- First paid test: Maya, a freelance web developer from his X/Threads/LinkedIn, pays $19 for the Freelancer Pricing Template by Dec 5, 2026.

Success check:
One freelancer buys the $19 template after completing the calculator. Specifically: Maya, a freelance web developer from his X/Threads/LinkedIn, pays $19 for the Freelancer Pricing Template by Dec 5, 2026.

Distribution:
- First channel: his X/Threads and LinkedIn; first named customer/community: Maya, a freelance web developer in his X/Threads audience.

Key metric:
- CTA click-to-purchase rate for calculator CTA, measured by Stripe order creation.
- Saved calculation count is secondary.

Preproduction branding: ToolRank
- App name: ToolRank.
- Logo/mark direction: A bracket glyph with one amber rank dot inside, representing a ranked tool card.
- Color palette: Graphite #14181C, Signal Amber #F2A65A, Paper #F7F4EF, Rule #2E3438.
- Typography pairing: Space Grotesk for headings, IBM Plex Mono for numbers and fields.
- Voice/tone: Direct, practical, no fluff; speaks like a freelancer pricing a job.
- Theme config: primary #14181C, accent #F2A65A, surface #F7F4EF, border #2E3438.

Acceptance criteria:
- User can sign in with Albert Pass WorkOS.
- Calculator saves result to Postgres.
- Tool registry updates ranking scores.
- Stripe checkout creates order.
- Paid order unlocks template download.
- Paid order creates review booking.
- Admin can update review status.
- Billing page shows order history.
- Failed Stripe payment does not unlock access.
- App runs from iMac with env config.

Non-goals:
- No 200-tool generation engine in first release.
- No localStorage-only persistence.
- No static demo without accounts.
- No external analytics provider.
- No Cloudflare Pages, Workers, Functions, or D1.
- No custom auth provider.
- No non-Stripe billing provider.

Security:
- WorkOS session cookies are HttpOnly.
- Stripe webhook secret is env-only.
- Admin actions require `ADMIN_EMAIL` match.
- Template downloads require paid order status.
- Review status changes require admin auth.
- Database credentials are env-only.

Testing:
- Calculator valid input returns $210/hr for sample dataset.
- Calculator invalid hours returns error and no CTA.
- Free user can save calculation.
- Free user cannot download template.
- Paid user can download template.
- Paid user can book review.
- Admin can mark review completed.
- Stripe webhook marks order paid.
- Failed payment shows error.
- WorkOS callback returns to dashboard.

Data flow:
- Visitor opens calculator.
- Calculator POSTs to Laravel route.
- Laravel validates and stores calculation if signed in.
- Valid result renders CTA.
- CTA opens Stripe Checkout.
- Stripe webhook updates order.
- Dashboard unlocks template/review.
- Admin updates review status.

WorkOS flow:
- User clicks Sign in with Albert Pass.
- WorkOS redirects to shared Albert Pass app.
- WorkOS returns callback to ToolRank redirect URL.
- Laravel creates session and redirects to dashboard.
- Logout clears session.

Stripe flow:
- User clicks Buy Template or Book Review.
- Laravel creates Stripe Checkout session.
- Stripe charges user.
- Webhook receives payment event.
- Laravel marks order paid.
- App grants access.
- Billing page shows status.

Review workflow:
- Seed review slots exist in `toolrank_review_slots`.
- User selects slot and pays $126.
- Paid order creates `toolrank_reviews` row.
- Admin sees booking in Review queue.
- Admin updates status to scheduled, completed, or cancelled.
- Dashboard shows status.

Template pack workflow:
- Template files are stored in app storage.
- Template pack page checks paid order.
- Download button serves file only if order paid.
- Download creates `toolrank_template_downloads` row.
- Billing page shows order status.

Tool registry workflow:
- User adds tool name, slug, intent, conversion, ease.
- Laravel computes total score.
- Dashboard sorts by total score.
- Tool cards link to calculator or template/review.
- Deleted tools remove rows from `toolrank_tools`.

Calculator workflow:
- Fields: project value, expenses, target profit, estimated hours.
- Calculate button submits POST.
- Laravel validates numeric fields and hours > 0.
- Result stored in `toolrank_calculations`.
- Result shows hourly rate or error.
- Valid result shows CTA.

Billing page workflow:
- Shows Free, Template Pack, Rate Review plans.
- Buy button opens Stripe Checkout.
- Order history lists Stripe order status.
- Cancel button cancels pending review.
- Failed payment shows error.

Settings page workflow:
- Shows WorkOS email and plan status.
- Shows saved calculations count.
- Logout button clears session.
- No editable password field because WorkOS handles auth.

Landing page workflow:
- Shows ranked tool cards from `toolrank_tools`.
- Shows calculator preview.
- Sign-in button opens WorkOS.
- Buy template button opens Stripe Checkout if signed in, otherwise sign-in first.

Sign-in page workflow:
- Shows Albert Pass sign-in button.
- Shows error if WorkOS callback fails.
- Redirects to dashboard on success.

Dashboard workflow:
- Shows top-ranked tools.
- Shows saved calculations.
- Shows unlocked template pack.
- Shows review status.
- Add tool form updates registry.

Review queue workflow:
- Admin sees paid bookings.
- Admin selects status.
- Admin adds notes.
- Save updates `toolrank_reviews`.
- Dashboard reflects status.

Data model notes:
- `toolrank_tools.total_score` is computed on save.
- `toolrank_orders.status` values: pending, paid, failed, cancelled.
- `toolrank_reviews.status` values: pending, scheduled, completed, cancelled.
- `toolrank_review_slots.status` values: open, booked, closed.
- `toolrank_template_downloads` prevents duplicate download tracking.
- `toolrank_settings` stores app flags such as `template_pack_unlocked`.

Shared database notes:
- The shared iMac Postgres database is the only app database.
- App tables are namespaced by app: `toolrank_`.
- The app can be disconnected by removing env DB config.
- Disconnecting does not delete app code or Stripe products.
- No per-app database is created.

Brand application:
- Starter kit theme config uses ToolRank brand values.
- Primary color: Graphite #14181C.
- Accent color: Signal Amber #F2A65A.
- Surface color: Paper #F7F4EF.
- Border color: Rule #2E3438.
- Headings use Space Grotesk.
- Numbers and fields use IBM Plex Mono.
- Buttons use amber accent on graphite surfaces.
