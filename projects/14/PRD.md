# PRD — #14 One obsessive recommender

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for the friend with great recommendations (nobody trusts Yelp reviews etc anymore because it's all bots and SEO, people will pay one obsessive person to just tell them where to eat and what to buy)"

Open question: None. The idea fits the decided stack. Viable slice: authenticated users pay Stripe, submit a recommendation request, D'Vaughn answers in the app, and the app stores requests, picks, ratings, rules, profiles, and billing status in the shared iMac Postgres database. A real user can sign in, use, and pay.

Stack fit: factory Laravel starter kit, shared Albert Pass WorkOS, per-app Stripe, shared iMac Postgres.

Problem: People distrust mass reviews because bots, SEO, and paid influence pollute recommendations. They want one trusted human curator who can give one confident pick for a specific taste, budget, and situation.

User: Marcus, 34, Cincinnati marketing manager. He wants one confident recommendation for dinner, shopping, or an event without browsing noisy review sites.

Core loop: Marcus signs in, pays or subscribes, submits city/occasion/budget/vibe/dietary/time constraints, D'Vaughn answers with one pick and reason, Marcus rates the pick, and the app stores the request, answer, rating, and billing status.

## App pages

| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the product and converts visitors to sign-in or billing. | Shows sample recommendations from seed data, pricing, and "Get one pick"; button routes to WorkOS sign-in or billing. |
| Sign-in | WorkOS authentication entry point. | Visitor clicks Sign in, shared Albert Pass WorkOS returns user, app creates or updates recommender_users, then redirects to dashboard. |
| Dashboard/home | Shows the user's current status and recent asks. | Signed-in user sees saved taste tags, recent requests, request status, billing status, and "Ask for a pick"; free users see sample recommendations and "Unlock asks". |
| Ask | Collects a recommendation request. | Paying user fills city, occasion, budget band, vibe, dietary need, and time available; Submit creates a pending request in recommender_requests and shows confirmation. |
| Request detail | Shows one request and its answer status. | User opens a request, sees submitted fields, curator status, pick if answered, rating buttons, and notes field; rating saves to recommender_ratings. |
| Recommendation | Shows the curator's final answer for a request. | Curator answer loads from recommender_picks; user sees pick, reason, status, rating buttons, and notes field; rating saves to recommender_ratings. |
| History | Shows all requests and ratings for the signed-in user. | User filters by status, city, occasion, and rating; each row opens Request detail; data loads from recommender_requests and recommender_ratings. |
| Curator queue | Lets D'Vaughn answer requests. | Curator sees pending requests, edits pick and reason, marks answered, and updates recommender_picks; changes persist in shared database. |
| Recommendation library | Lets the curator manage seed recommendation rows. | Curator edits city, occasion, budget band, vibe, dietary need, pick, and reason; changes save to recommender_recommendations and affect future matching. |
| Settings/account | Manages user profile and saved preferences. | User edits taste tags, dietary needs, budget preference, and saved city; changes save to recommender_profiles. |
| Billing | Handles Stripe plans and account status. | User chooses $5 single recommendation or $10–25/mo unlimited; Stripe checkout creates subscription or payment; app grants access and shows invoices. |
| Invoices | Shows paid Stripe invoices and access grants. | User views invoice status, amount, date, and paid grants; data loads from recommender_invoices and recommender_access_grants. |

No single-page scope: every button and field above performs a real action against the app or shared database. No stubs, placeholders, or coming-soon pages are allowed.

## Data model

| Table | Columns | What it stores |
|---|---|---|
| recommender_users | id, workos_user_id, email, name, created_at, updated_at | Maps WorkOS users to app users. |
| recommender_requests | id, user_id, city, occasion, budget_band, vibe, dietary_need, time_available, status, created_at, answered_at | Each paid or pending recommendation request. |
| recommender_picks | id, request_id, pick_name, reason, source_recommendation_id, curator_id, created_at | The human curator's final answer for a request. |
| recommender_recommendations | id, city, occasion, budget_band, vibe, dietary_need, pick_name, reason, updated_at | Seed and manually updated curator recommendation table. |
| recommender_ratings | id, request_id, user_id, rating, comment, created_at | User yes/no rating and optional comment. |
| recommender_rules | id, priority, match_field, fallback_order, created_at | Deterministic matching rules used by the app. |
| recommender_profiles | id, user_id, taste_tags, dietary_need, budget_preference, city, created_at, updated_at | Saved user taste profile. |
| recommender_curators | id, user_id, role, created_at | Marks D'Vaughn as curator and controls queue access. |
| recommender_subscriptions | id, user_id, plan, status, stripe_customer_id, stripe_subscription_id, created_at, updated_at | Billing status and Stripe linkage. |
| recommender_access_grants | id, user_id, grant_type, amount, stripe_payment_id, status, created_at, expires_at | One-time paid asks and unlimited access grants. |
| recommender_invoices | id, user_id, stripe_invoice_id, amount, status, created_at | Stripe invoice records for paid asks and subscriptions. |
| recommender_activity_log | id, user_id, action, request_id, created_at | Audit trail for request creation, curator answer, rating, and billing changes. |
| recommender_tags | id, name, created_at | Taste tags used in profiles and request matching. |
| recommender_curator_notes | id, request_id, curator_id, note, created_at | Curator notes attached to a request before final answer. |
| recommender_settings | id, app_name, default_plan, created_at | App-level config values. |

Shared database: all persistent product data lives in the shared iMac Postgres database, namespaced with `recommender_` tables. The app connects via env config; disconnecting the app from the shared database stops pointing at it, but the app itself remains. Browser stores only transient UI state, not product data. There is no per-app database.

Seed data ships on day one: the 15 recommendation rows below, default deterministic rules, curator role for D'Vaughn, and default taste tags.

## Auth

Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.

Albert Pass application name: Albert Pass by Glenride.

| Role | Can do |
|---|---|
| Visitor | View landing page, sample recommendations, pricing, and sign in. |
| Signed-in free user | View profile, save taste tags, view sample recommendations, and go to billing. |
| Signed-in paying user | Submit requests, receive curator answers, rate picks, manage subscription, and view invoices. |
| Curator | View queue, edit answers, mark requests answered, and update recommendation table. |

WorkOS callback URL: `/auth/workos/callback` is registered under the shared Albert Pass application.
Session: WorkOS session controls access to dashboard, Ask, Curator queue, Settings, Billing, and Invoices.
Role checks: `recommender_curators.role = curator` grants curator access; Stripe status grants paid access.
Free users cannot submit paid requests until Stripe access is active.

## Billing

Stripe stays per-app with its own Stripe products, prices, and webhook secret.

| Plan | Price | Stripe behavior | Access |
|---|---|---|---|
| Single recommendation | $5 | Stripe one-time checkout; app grants one pending request; failed payment leaves request draft and shows retry. | One curator answer within 24 hours. |
| Unlimited monthly | $10–25/mo, default $15 | Stripe subscription; subscribe grants unlimited asks; cancel revokes unlimited access after billing period; failed payment blocks unlimited asks and Stripe retries. | Unlimited requests while subscription is active. |

On subscribe: Stripe creates subscription, app sets `recommender_subscriptions.status = active`, and dashboard unlocks Ask.
On cancel: Stripe cancels subscription, app sets status to canceled, and Ask button routes to billing.
On failed payment: Stripe retries, app blocks unlimited asks, and one-time paid requests remain usable if already paid.
Stripe webhook events update `recommender_subscriptions.status` and `recommender_access_grants`.
Access checks: Ask is enabled only when a paid grant or active subscription exists.
Stripe products: single recommendation and unlimited monthly are created per app in Stripe.
Invoice page lists Stripe invoices and paid grants.

## Hosting

Each app runs live on the iMac using the factory Laravel starter kit.
The app's live URL is served from the iMac, and the shared Postgres database is on the same iMac.
The app connects to the shared database through env config; no hard-coded URLs are used.
Env config includes `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`, and `WORKOS_CALLBACK_URL`.
No Cloudflare Pages, Workers/Functions, or D1 is used.
The iMac is the live host for the app and the shared database.
Health check: `/health` returns app status and database connection status.

## What the real build adds

- WorkOS sign-in through the shared Albert Pass application.
- Stripe billing with per-app Stripe products, prices, and webhook secret.
- Shared iMac Postgres persistence namespaced by app.
- Request submission with validation and status tracking.
- Curator queue with edit, answer, and mark-complete actions.
- Deterministic matching against seed recommendation rows.
- Rating storage and request history.
- Profile settings for taste tags, dietary needs, budget preference, and city.
- Billing status, invoices, and access checks.
- Live URL served from the iMac.
- Seed data import and rule tables.
- Request status workflow and curator notes.
- Env-driven database connection that can be disconnected without losing the app.

## Monetization

Buyer: Marcus, a 34-year-old Cincinnati marketing manager who wants one confident recommendation instead of browsing reviews.

Price: $5 per recommendation; $10–25/mo for unlimited asks.

What paying adds beyond the free page: A real human curator, D'Vaughn, answers within 24 hours inside the app instead of the static page showing only hardcoded sample picks.

First paid test: Marcus pays $5 for one Cincinnati dinner recommendation within 7 days of the page being shared.

## Distribution

First channel: D'Vaughn's X/Threads posts via the bot only; first named customer/community: Marcus and the Cincinnati Food & Drink community.

## Success check

Marcus signs a pilot and pays $5 for one Cincinnati recommendation; usage counts are secondary.

## Explicit rules

| Rule | Behavior |
|---|---|
| No learned preferences | The app does not learn preferences from ratings. |
| No live search | The app does not search live web data. |
| No recommendation algorithm | The app uses deterministic row matching, not ML or ranking. |
| Exact match first | The app selects the first seed row matching city, occasion, budget band, vibe, and dietary need. |
| Fallback match | If no exact row matches, the app selects closest by city and occasion, then budget band, then vibe. |
| Curator control | D'Vaughn manually updates the recommendation table in the app. |
| No paid placement | Recommendations are not sponsored or paid by venues. |
| No user-generated reviews | Only the curator's pick is shown as the recommendation. |

## Seed data

| City | Occasion | Budget band | Vibe | Dietary need | Pick | Reason |
|---|---|---|---|---|---|---|
| Cincinnati | Dinner | $25–50 | Casual | None | The Old Market | Reliable neighborhood spot with strong comfort food and low decision noise. |
| Cincinnati | Dinner | $50–80 | Romantic | None | The Rookery | Better for a date because it feels intentional rather than generic. |
| Cincinnati | Dinner | $25–50 | Casual | Vegetarian | The Old Market | Has enough vegetarian-friendly options without forcing a complicated search. |
| Cincinnati | Dinner | $50–80 | Romantic | Vegetarian | The Rookery | Vegetarian options are easier to navigate in a more curated setting. |
| Cincinnati | Lunch | $10–25 | Quick | None | The Old Market | Fast, familiar, and good for a low-risk midday choice. |
| Cincinnati | Lunch | $10–25 | Quick | Vegetarian | The Old Market | Vegetarian lunch options are simple and predictable. |
| Cincinnati | Date night | $50–80 | Romantic | None | The Rookery | Best fit when the user wants one confident answer instead of browsing. |
| Cincinnati | Date night | $50–80 | Romantic | Vegetarian | The Rookery | Works for vegetarian guests without making the recommendation feel risky. |
| Cincinnati | Work meal | $25–50 | Casual | None | The Old Market | Good for a practical, no-drama meal with coworkers. |
| Cincinnati | Work meal | $25–50 | Casual | Vegetarian | The Old Market | Vegetarian-friendly enough for a mixed group. |
| Cincinnati | Weekend brunch | $10–25 | Casual | None | The Old Market | Low-risk brunch choice for a relaxed weekend plan. |
| Cincinnati | Weekend brunch | $10–25 | Casual | Vegetarian | The Old Market | Vegetarian brunch options are easy to explain and easy to trust. |
| Cincinnati | Gift shopping | $20–50 | Curated | None | Cincinnati Food & Drink gift market | Fits when the user wants one place to buy a thoughtful local gift. |
| Cincinnati | Gift shopping | $20–50 | Curated | Vegetarian | Cincinnati Food & Drink gift market | Good for vegetarian-friendly gift items without needing a broad search. |
| Cincinnati | Event | $25–50 | Curated | None | Cincinnati Food & Drink community event | Best when the user wants a local, human-vetted experience rather than a tourist trap. |

## Preproduction branding: One Confident Pick

App name: One Confident Pick.

Logo/mark direction: A circular plate with one fork pointing to a single dot; the mark is a plate-and-arrow glyph that signals one pick, not a list.

Color palette: Ink #12100e, Warm Amber #f4b942, Sage #7f8c8b, Paper #f7f4ef.

Typography pairing: Fraunces for headings, Inter for UI text.

Voice/tone: Direct, confident, human; the app says "one pick, no noise" and avoids review-site hype.
