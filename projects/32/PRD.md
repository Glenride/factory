# PRD — #32 Trigger-based cold outreach

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: Full autonomous monitoring and sending across arbitrary websites is not viable on the decided stack without external email/monitoring services. Scope narrowed to a Laravel app that stores rules, checks user-added URLs via HTTP requests, generates teardowns, queues outreach, and sends only when SMTP is configured.

Source thesis: "build for cold outreach that doesn't look like cold outreach. Mass blasting 50,000 people with "Hope this finds you well" is dead lol. Build an agent that watches for one specific trigger like a new VP hire or a broken checkout page, builds a custom teardown on the fly, and sends it before a human SDR even wakes up."

Problem: Cold outreach fails because it is generic, slow, and obvious. Mass blasts with “Hope this finds you well” are ignored. The better approach is a timely, specific, useful artifact triggered by a real event. The prototype cannot monitor, generate, or send anything live; it shows one hardcoded sample trigger, a hardcoded teardown, and a copyable message.

User: Maya, a founder of a Shopify store who just lost checkout sessions because shipping costs appear late in the checkout flow and would pay for a teardown that helps her reply to prospects without sounding like spam.

Core loop:
1. Maya signs in through Albert Pass WorkOS.
2. Maya adds a target URL, recipient name, and recipient email.
3. The app runs stored rules against the URL and stores evidence.
4. The app generates a teardown from the evidence.
5. The app creates a short outreach message.
6. Maya sends via configured SMTP or marks the message sent manually.

App pages:
- Landing: explains the app, shows the sample teardown, has a real WorkOS sign-in button, and links to billing.
- Sign-in: redirects to the shared Albert Pass WorkOS application, returns to dashboard after callback, and shows error if WorkOS auth fails.
- Dashboard/home: lists active targets, latest teardowns, outreach queue, plan status, and a real Run checks button that triggers scheduled checks.
- Trigger rules: lists rules, lets Maya toggle active rules, edit severity, and save changes to the shared database.
- Target URLs: form with company, URL, recipient name, recipient email, trigger type; Save stores a row; Run check fetches the URL, applies rules, and creates a check row.
- Teardowns: lists generated teardowns with issue, evidence, fix, impact; Generate teardown button creates a teardown from the latest check; Copy message button copies the generated message.
- Outreach queue: lists messages with status Draft, Queued, Sent; Send via SMTP button sends if SMTP env is configured; Mark sent button records manual send; Export CSV button downloads the queue.
- Settings/account: shows WorkOS profile, plan, SMTP status, shared database status, and a Test database connection button that queries the shared Postgres database.
- Billing: shows Stripe plan cards, Subscribe button, Cancel button, Update payment method button, and invoice history.

Real buttons:
| Page | Button/field | Real behavior |
|---|---|---|
| Landing | Sign in | Opens shared Albert Pass WorkOS sign-in. |
| Dashboard | Run checks | Runs rule checks for active targets and updates check rows. |
| Target URLs | Save target | Inserts or updates an app32_targets row. |
| Target URLs | Run check | Fetches URL, applies rules, inserts app32_checks row. |
| Teardowns | Generate teardown | Creates app32_teardowns row from latest check. |
| Teardowns | Copy message | Copies app32_messages body to clipboard. |
| Outreach queue | Send via SMTP | Sends message through configured SMTP and marks Sent. |
| Outreach queue | Mark sent | Records manual send in app32_outreach_events. |
| Outreach queue | Export CSV | Downloads current outreach queue as CSV. |
| Settings | Test database connection | Runs a Postgres query against shared database and shows status. |
| Billing | Subscribe | Creates Stripe subscription and unlocks paid features. |
| Billing | Cancel | Cancels Stripe subscription and returns app to Free. |
| Billing | Update payment method | Opens Stripe billing portal for the app subscription. |

Explicit rules:

| Trigger type | Rule | Severity score |
|---|---|---:|
| Broken checkout page | Checkout page contains “Continue to payment” but does not contain “shipping cost” or “shipping options” before that button | 8 |
| Missing mobile CTA | Sample mobile screenshot has no visible CTA above the fold | 6 |
| Broken link | Hardcoded sample link is marked as 404 in the sample dataset | 5 |

Rule behavior:
- Broken checkout page and broken link are auto-checked from fetched URL text and HTTP status.
- Missing mobile CTA is a manual evidence trigger; Maya can add evidence text and the app stores it.

Keyword map:

| Trigger | Keywords to look for | Missing signal |
|---|---|---|
| Broken checkout page | checkout, shipping, continue to payment | shipping cost, shipping options |
| Missing mobile CTA | mobile, CTA, buy, sign up | visible button above fold |
| Broken link | link, 404, broken | working destination |

Seed data:

| Field | Sample value |
|---|---|
| Trigger type | Broken checkout page |
| Company | Acme Checkout Co. |
| URL | https://acmecheckout.example.com/checkout |
| Issue found | Shipping cost appears only after the user clicks “Continue to payment” |
| Evidence | Screenshot description: final checkout screen shows “Continue to payment” but no shipping cost line |
| Why it matters | Unexpected shipping cost causes checkout abandonment |
| Fix | Show shipping cost above “Continue to payment” |
| Estimated impact | +5–10% checkout completion, proposal |
| Recipient | Maya, Acme Checkout Co. founder |

Copyable message template:

```text
Hi Maya,

I noticed Acme Checkout Co. does not show shipping cost before the “Continue to payment” button.

Fix: show shipping cost above the payment button.

Impact: likely reduces checkout abandonment.

Reply if you want the full teardown.
```

Data model:

| Table | Purpose | Key columns |
|---|---|---|
| app32_rules | stores trigger rules | id, trigger_type, rule_text, severity, active, created_at |
| app32_targets | stores target companies | id, user_id, company, url, recipient_name, recipient_email, trigger_type, status, last_checked_at, created_at |
| app32_checks | stores URL check results | id, target_id, trigger_type, status, evidence_text, severity, checked_at |
| app32_teardowns | stores generated teardowns | id, target_id, trigger_type, issue, evidence, why_it_matters, fix, estimated_impact, generated_at |
| app32_messages | stores outreach drafts | id, teardown_id, body, status, sent_at, created_at |
| app32_outreach_events | stores send, mark-sent, export actions | id, message_id, action, actor, created_at |
| app32_plan_states | mirrors Stripe plan for app access | id, user_id, plan, status, stripe_subscription_id, updated_at |

Data model notes:
- All app tables live in the shared iMac-hosted Postgres database, namespaced by app32_.
- Seed data ships on day one as Laravel seeders for rules, keyword map, sample target, sample teardown, and sample message.
- The app connects to the shared database via env config; disconnecting means the app stops pointing at it, and the app itself is not lost.
- There is no per-app database and no localStorage persistence.
- Browser local storage is not used for product data; UI filters are session-only and not persisted.

Auth:
- Visitor: can view landing, sample teardown, pricing, and sign-in page.
- Signed-in free user: can add one manual target, edit a message draft, view sample data, and run a manual check.
- Paying user: can add unlimited targets, run scheduled checks, generate teardowns, send via SMTP when configured, export CSV, and manage billing.
- Sign-in is through the shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under it.
- There is no per-app WorkOS application, client ID, or API key.
- WorkOS user ID maps to app32_targets.user_id and app32_plan_states.user_id.
- Paid access is checked from app32_plan_states before enabling paid features.

Billing:
| Plan | Price | Stripe action |
|---|---:|---|
| Free | $0/mo | No Stripe subscription; app allows manual targets and drafts. |
| Pilot | $49/mo per seat | Stripe subscription created; app enables scheduled checks, unlimited targets, SMTP send, and CSV export. |

Billing behavior:
- Subscribe: Stripe creates a subscription, webhook updates app32_plan_states, paid features unlock immediately.
- Cancel: Stripe subscription ends, webhook sets plan to Free, paid features disable, existing data remains.
- Failed payment: Stripe webhook marks subscription past_due, app blocks paid features and shows an in-app billing notice.
- Stripe webhook receives subscription.created, subscription.updated, and subscription.deleted events.
- Stripe is per-app with its own Stripe products, prices, and webhook secret.

Hosting:
- Built from the factory Laravel starter kit with WorkOS auth and Stripe billing already present.
- Each app has a live URL served live from the iMac.
- The Laravel app runs live on the iMac, and the shared Postgres database is on the same machine.
- Env config supplies APP_URL, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD, WORKOS_CALLBACK_URL, STRIPE_SECRET_KEY, STRIPE_WEBHOOK_SECRET, SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD.
- Laravel scheduler runs checks every 15 minutes for active targets.
- Laravel HTTP client fetches target URLs and stores status and text evidence in app32_checks.
- No hard-coded URLs are used.

What the real build adds:
- Real WorkOS accounts instead of a static page.
- Shared Postgres persistence instead of browser localStorage.
- Rule tables and keyword tables instead of hardcoded page text.
- Scheduled HTTP checks against user-added URLs.
- Generated teardowns stored in the database.
- Outreach queue with SMTP send when configured.
- Stripe billing and plan gating.
- Settings, billing, export, and database connection status.
- No AI chatbot; teardown generation is rule-based from stored evidence.
- No CRM integrations; export CSV only.

Non-goals:
- No CRM integrations.
- No multi-channel campaigns.
- No AI chatbot.
- No unlimited trigger types.
- No legal/compliance workflows.
- No live monitoring of arbitrary websites beyond user-added URLs.
- No mobile app.

Monetization
- Buyer: Maya, a founder of a Shopify store with a checkout conversion problem.
- Price: $49/mo per seat, proposal.
- What paying adds beyond the free page: a manually curated trigger list and delivered teardown batch, not automated in the static prototype.
- First paid test: Maya pays $49 for a 10-teardown batch by Friday of the first pilot week.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named community: Gitcoin/Techne audience; first pilot customer: Maya, a founder from D'Vaughn's network.

Success check: Maya signs a pilot and pays $49 for a 10-teardown batch, then books one meeting from it. Secondary: 10 page views and 3 copied messages. Next step after the prototype: manually run trigger monitoring and send teardowns; not part of the static page.

Preproduction branding: SignalTeardown
Name: SignalTeardown
Logo/mark direction: A red radar sweep over a checkout cart with a broken shipping line; the mark is a simple geometric radar arc plus cart glyph.
Color palette: Signal Red #E63946, Midnight #111827, Paper #F4F1EA, Lime #7C9A66.
Typography: Space Grotesk for headings, IBM Plex Mono for data and message body.
Voice/tone: Direct, specific, and founder-friendly; no fluff, no spammy greetings.
