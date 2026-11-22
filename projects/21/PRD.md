# PRD — #21 Human-made anti-AI premium

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static page is not a real app; the viable product is a human-made artifact provenance marketplace.

Source thesis: "build for the anti-AI premium (as everything gets generated, human-made and unpolished become status symbols people pay up for)"

Build constraints:
- Backend: factory Laravel starter kit.
- Auth: shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- Billing: Stripe per app with its own Stripe products, prices, and webhook secret.
- Database: shared Postgres on the iMac, namespaced by app; no per-app database.
- No Cloudflare Pages, Workers/Functions, or D1.
- No localStorage-only persistence, mock buttons, static-only data, stubs, placeholders, coming soon pages, or dead buttons.
- No feature outside Laravel, WorkOS, Stripe, and Postgres.

What NOT to build:
- No AI detection tools.
- No escrow, shipping, dispute resolution, or full marketplace operations.
- No analytics dashboard.
- No complex provenance verification.
- No branding polish that makes the app feel AI-generated.
- No hardcoded-only data where stored data belongs.

Real app scope:
- The app is a Laravel app built from the factory Laravel starter kit.
- WorkOS auth and Stripe billing are built into the starter kit.
- The app uses the shared Postgres database hosted on the iMac, namespaced by app.
- The static prototype is the design reference only.

Problem:
As AI-generated content becomes cheap and abundant, “human-made” becomes scarce. People will pay for proof of imperfection, effort, context, and unpolished authenticity. The product turns human-made artifacts into status symbols.

User:
Maya, a Den community collector persona, 34, wants to buy one visibly human object to signal taste. She pays $150 for a one-of-one handmade artifact with provenance.

Core loop:
1. A creator submits an artifact with visible imperfections, process notes, creator context, and scarcity.
2. The app scores the artifact using stored human-proof rules and shows a status badge.
3. A collector buys the artifact through Stripe and receives a provenance packet and certificate.

App pages (no single-page scope):
- Landing: shows featured artifact, human-proof score, status badge, sign-in CTA, submit CTA; sign-in opens WorkOS, submit opens WorkOS then submit form.
- Sign-in: WorkOS sign-in page; after sign-in redirects to dashboard; unauthenticated users cannot buy or submit.
- Dashboard/home: shows user profile, recent submissions, recent orders, featured artifacts, submit button, marketplace link; each button opens the matching page.
- Marketplace: lists public artifacts with title, creator, price, score, badge; filters by badge and price; clicking an artifact opens artifact detail.
- Artifact detail: shows artifact fields, score, badge, provenance packet, creator story, buy button; buy button creates Stripe Checkout for signed-in users.
- Submit artifact: form with title, description, creator name, situation, visible imperfections, process notes, scarcity, price; save stores artifact, computes score, shows badge, redirects to creator dashboard.
- Edit artifact: form updates stored artifact fields; save recomputes score and badge; delete removes artifact and related orders remain visible.
- Creator dashboard: lists user's artifacts, edit button opens edit form, delete button removes artifact, view orders button shows paid orders for that artifact.
- Order confirmation: shows paid artifact, Stripe payment status, provenance packet, certificate, download printable packet button; download renders stored packet as printable HTML.
- Settings/account: shows WorkOS profile, email, billing status, subscription status, logout; edit profile saves to app user table.
- Billing: lists plans, purchase history, Stripe subscription status, manage membership button; manage membership calls Stripe subscription update/cancel.

Data model (Laravel migrations):
- Shared Postgres on the iMac, namespaced by app; app connects via env config; disconnecting stops app data access but does not destroy the app.
- There is no per-app database.
- `human_artifacts_users`: id bigint PK, workos_user_id text, name text, email text, role text, created_at timestamp, updated_at timestamp.
- `human_artifacts_creators`: id bigint PK, user_id bigint FK, name text, situation text, confirmed boolean, created_at timestamp, updated_at timestamp.
- `human_artifacts_artifacts`: id bigint PK, creator_id bigint FK, title text, description text, price_cents integer, status text, created_at timestamp, updated_at timestamp.
- `human_artifacts_signals`: id bigint PK, artifact_id bigint FK, signal_type text, evidence_text text, created_at timestamp.
- `human_artifacts_rules`: id bigint PK, signal_type text, rule_text text, score_delta integer, created_at timestamp.
- `human_artifacts_scores`: id bigint PK, artifact_id bigint FK, score integer, badge text, computed_at timestamp.
- `human_artifacts_orders`: id bigint PK, artifact_id bigint FK, buyer_id bigint FK, amount_cents integer, stripe_payment_intent_id text, status text, created_at timestamp, updated_at timestamp.
- `human_artifacts_subscriptions`: id bigint PK, user_id bigint FK, stripe_subscription_id text, plan text, status text, created_at timestamp, updated_at timestamp.
- `human_artifacts_certificates`: id bigint PK, artifact_id bigint FK, order_id bigint FK, title text, body text, created_at timestamp.
- Browser local storage: none for product data; only WorkOS session cookies and Stripe checkout state.
- Seed data ships on day one: Glenride camel mark artifact, D’Vaughn creator pending confirmation, human-proof signals, scoring rules, status badges.

Data model notes:
- `human_artifacts_rules` stores the scoring rules used by the app.
- `human_artifacts_signals` stores the evidence text used to evaluate each artifact.
- `human_artifacts_scores` stores the computed score and badge for each artifact.
- `human_artifacts_orders` stores Stripe payment status for each artifact purchase.
- `human_artifacts_subscriptions` stores Stripe membership status for each user.
- `human_artifacts_certificates` stores the certificate text shown after purchase.
- The shared database is namespaced by app, so other factory apps do not collide.
- The app can be disconnected from the shared database without deleting the app code or deployment.

Feature end-to-end:
- Submit artifact: user signs in, fills form, app inserts artifact and signals, computes score, stores score, shows badge.
- Buy artifact: user signs in, clicks buy, app creates order, Stripe Checkout opens, Stripe webhook updates order, app unlocks provenance packet.
- Edit artifact: user opens edit form, app updates artifact and signals, recomputes score, stores new score, shows badge.
- Delete artifact: user clicks delete, app removes artifact and signals, orders remain as historical records.
- Manage membership: user clicks manage membership, Stripe portal opens, subscription status updates, app unlocks or closes paid features.
- Download provenance packet: app renders stored artifact fields, signals, score, badge, creator story, and certificate as printable HTML.
- Marketplace filters: app queries artifacts by badge and price, returns matching rows, displays results.
- Billing history: app queries orders and subscriptions, displays status, retry button opens Stripe Checkout again for failed orders.

Rules:
| Signal | Rule | Score |
|---|---|---|
| Visible imperfection | +2 if artifact contains “uneven,” “smudge,” “ink bleed,” or “margin note” | +2 |
| Process notes | +2 if artifact contains “minutes,” “drafts,” or “no templates” | +2 |
| Creator context | +1 if creator name and situation are present | +1 |
| Scarcity | +1 if “one-of-one” appears | +1 |
| AI suspicion | -2 if “AI-generated,” “template,” “stock,” or “auto” appears | -2 |

Status badge rule:
| Score | Badge shown in app |
|---|---|
| 6 or higher | Human-made premium |
| 4 to 5 | Human-made, needs more proof |
| 3 or lower | Not enough proof |

Sample data:
| Field | Seed value |
|---|---|
| Artifact | Glenride camel mark |
| Creator | D’Vaughn, pending confirmation |
| Type | Hand-drawn camel mark |
| Visible imperfections | uneven line, ink bleed, margin note |
| Process notes | 12 minutes, three drafts, no templates |
| Scarcity | one-of-one |
| Price | $150 |
| Social proof | 3 collectors expressed interest |

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: browse public artifacts, view scores, view status badges, cannot buy or submit.
- Signed-in free user: create profile, submit artifact, edit own artifact, view own submissions, view public provenance.
- Creator role: submit artifact, edit artifact, view orders for own artifact.
- Collector role: browse marketplace, buy artifact through Stripe, view paid orders.
- Paying user: buy artifact through Stripe, unlock provenance packet, view certificate, download printable provenance packet, manage membership.

Billing:
- Stripe is built into the factory Laravel starter kit and stays per app.
- Free plan: browse, submit, view public artifact score.
- Pro Collector plan: $150/month, unlocks provenance packet, certificate, downloadable packet, and early access to new artifacts.
- Artifact purchase: $150 one-time Stripe Checkout for the Glenride camel mark or any listed artifact.
- On subscribe: Stripe creates subscription, app sets user plan to Pro Collector, unlocks paid features.
- On cancel: Stripe cancels subscription, app sets plan to Free, paid features close, completed orders remain visible.
- On failed payment: Stripe marks subscription failed, app revokes paid features, user sees billing page with retry option.
- On artifact purchase success: Stripe payment intent succeeds, order status becomes paid, provenance packet unlocks.
- On artifact purchase failure: Stripe payment intent fails, order status becomes failed, user sees retry option.
- On refund: Stripe webhook marks order refunded, certificate remains visible, order status updates to refunded.

Hosting:
- Live URL per app: `https://handmark.example` (factory configures actual domain).
- The Laravel starter kit runs live on the iMac.
- The app uses the shared Postgres database hosted on the same iMac via env config.
- Env config includes `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `APP_URL`, shared `WORKOS_CLIENT_ID`, `STRIPE_SECRET_KEY`, and `STRIPE_WEBHOOK_SECRET`.
- Disconnecting the app from the shared database stops app data access but does not remove the app.
- No Cloudflare Pages, Workers/Functions, or D1 is used.

What the real build adds:
- WorkOS auth replaces static mock buttons.
- Stripe Checkout replaces mock buy/waitlist clicks.
- Postgres persistence replaces localStorage.
- Creator submission forms replace hardcoded sample data.
- Server-side scoring replaces static badge display.
- Provenance packet pages replace hardcoded proof text.
- Billing history and subscription status replace proposal-only pricing.
- Order confirmation page replaces mock message.
- A live URL makes the product shippable.
- Seed rules make scoring repeatable.

Monetization:
- Buyer: Maya, a Den community collector persona who wants visibly human work.
- Price: $150 for the first artifact, proposal and unverified; alternative 15% commission on artifact sales, proposal and unverified.
- What paying adds beyond the free page: provenance packet with process notes, time spent, creator story, and a displayed “human-made” certificate.
- First paid test: Maya, or another Den community collector, pays $150 through Stripe for the Glenride camel mark artifact within 7 days of the app being published.

Distribution:
First channel: D’Vaughn’s X/Threads via the bot only. First named customer or community: Den community collectors.

Success check:
The app succeeds if one named buyer pays $150 through Stripe for one artifact, or one named creator signs a pilot by submitting an artifact with a price attached. Usage counts are secondary only.

Measure:
- Time to understand the concept: under 10 seconds, secondary signal only.
- Buy button clicks: measured from real Stripe Checkout starts, secondary signal only.
- Qualitative reaction: users say they would pay for something similar, secondary signal only.
- Creator interest: at least one creator submits an artifact with a price attached, secondary signal only.

Key insight:
The product is not selling content. It is selling the premium of human origin.

Preproduction branding: Handmark
- App name: Handmark.
- Logo/mark direction: a rough hand-stamped seal with an imperfect camel line and ink bleed.
- Color palette: Ink #171717, Paper #f4f1ea, Rust #d94f35, Moss #2f5d5a.
- Typography pairing: Fraunces for headings, IBM Plex Mono for labels and body.
- Voice/tone: tactile, direct, anti-polished; it talks like a collector’s note, not a tech product.
- Brand application: starter kit theme config uses these colors, fonts, and mark direction.
