# PRD — #34 Food and toxin awakening

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for the food and toxin awakening (people are finally waking up to ultra processed food, microplastics, and why everyone feels sick and tired all the time)"

Open question: The original static-only scope is not viable as a real app; this PRD narrows to a sign-in app with shared database, Stripe billing, and pages on the factory Laravel starter kit.

Stack fit: The app uses the factory Laravel starter kit, shared Albert Pass WorkOS auth, per-app Stripe billing, and the shared iMac-hosted Postgres database. No feature requires a stack outside this decided stack.

Buildable checks:
- Laravel starter kit provides WorkOS auth and Stripe billing hooks.
- Shared Postgres supports app tables namespaced by `ft_`.
- Laravel routes serve landing, dashboard, lookup, detail, plan, tracker, history, settings, billing, and help pages.
- Stripe webhook updates subscription status in `ft_subscriptions`.
- WorkOS callback is registered only for this app under Albert Pass.
- Seeders load rules, keyword map, and 15 sample items on first deploy.

Problem: People are waking up to ultra-processed food, additives, microplastics, and environmental toxins, but they lack a simple way to understand what is making them feel sick, tired, foggy, or inflamed.
Caution: No medical claims. Every flag is labelled “common concern, not a diagnosis.” No fear-based copy.
User: Maya, 34, a parent in the Den who has fatigue, brain fog, digestive issues, and skin problems. She wants practical food and household toxin awareness without becoming a medical expert. She would pay for a simple tool that helps her identify one common concern and choose one safer swap.
Distribution: First channel: his X/Threads and the Den. First named customer/community: Maya, a Den member.

Core loop in 3 steps:
1. Enter a food, product, or habit.
2. See simple risk flags: ultra-processed, additives, plastic packaging, high sugar, inflammatory ingredients.
3. Get one practical swap and log how the user feels after trying it.

Explicit rules — no magic:

Risk-score rule:
- +1 for ultra-processed
- +1 for additives
- +1 for plastic packaging
- +1 for high sugar
- +1 for inflammatory ingredients

Score bands:
- 0–1: low concern
- 2–3: watch
- 4+: swap now

Keyword map:
| Keyword | Flag |
|---|---|
| “cereal,” “snack,” “pizza,” “chips,” “bread,” “deli,” “instant,” “frozen,” “protein bar” | ultra-processed |
| “artificial,” “flavor,” “color,” “preservative,” “sweetener” | additives |
| “plastic,” “bottle,” “wrap,” “container,” “microwave” | plastic packaging |
| “syrup,” “sugar,” “sweet,” “juice,” “soda,” “ice cream” | high sugar |
| “seed oil,” “margarine,” “shortening,” “fried” | inflammatory ingredients |

Seed dataset shipped on day one:

| Item | Flags | Score | Plain-language concern | Safer swap |
|---|---|---:|---|---|
| Breakfast cereal | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Oats or eggs |
| Flavored yogurt | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Plain yogurt |
| Soda | additives, high sugar, plastic packaging | 3 | Watch: common concern, not a diagnosis | Sparkling water |
| Energy drink | additives, high sugar, plastic packaging | 3 | Watch: common concern, not a diagnosis | Water or coffee |
| Frozen pizza | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Homemade pizza |
| Chips | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Nuts or popcorn |
| Bread | ultra-processed, additives | 2 | Watch: common concern, not a diagnosis | Sourdough or whole grain |
| Deli meat | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Cooked chicken |
| Microwave meal | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Leftovers |
| Plastic water bottle | plastic packaging, plastic exposure | 2 | Watch: common concern, not a diagnosis | Glass bottle |
| Canned soup | additives, ultra-processed, plastic-lined packaging | 3 | Watch: common concern, not a diagnosis | Homemade soup |
| Ice cream | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Frozen fruit |
| Protein bar | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Nuts |
| Instant noodles | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Dried pasta plus vegetables |
| Plastic food container | plastic packaging, plastic exposure | 2 | Watch: common concern, not a diagnosis | Glass container |

Scope constraints:
- No medical diagnosis, lab testing, AI chatbot, marketplace, affiliate links, fear-based marketing, supplement recommendations, or long educational articles.
- No native mobile app; responsive web app served from the iMac.
- No localStorage-only persistence; all product data is stored in the shared database.
- No per-app WorkOS application; only this app’s callback URL is registered under Albert Pass.
- No Cloudflare Pages, Workers/Functions, or D1; the decided stack is Laravel starter kit, WorkOS, Stripe, and shared iMac Postgres.

App pages:

| Page | Purpose | End-to-end behavior |
|---|---|---|
| Landing | Explain the app, show sample items, and start sign-in. | Visitor sees hero, 3 sample items, pricing, and “Sign in with Albert Pass”; clicking sample item opens public item detail. |
| Sign-in | Authenticate through shared Albert Pass WorkOS. | User clicks sign-in, WorkOS redirects back to this app’s callback URL, starter kit creates session, app loads dashboard. |
| Dashboard/home | Show today’s concern, saved items, and next swap. | Signed-in user sees recent lookup, saved items, feeling trend, and “Add item” button; each card links to item detail or tracker. |
| Item lookup | Search or add a food/product/habit. | User types item, app applies keyword rules and stored flags, returns score, concern, and safer swap; “Save” creates user_item row. |
| Item detail | Show why an item is flagged and what to change. | User sees flags, score band, plain concern, safer swap, “Try swap” button; clicking creates swap row and opens tracker. |
| Swap plan | Turn one flagged item into a weekly plan. | User selects swap, chooses start day, app creates plan row and reminder fields; “Mark done” updates status. |
| Feeling tracker | Log energy, digestion, skin, mood after a swap. | User enters 1–5 values and note, app saves feeling_log row, dashboard updates trend. |
| History | Review saved items, swaps, and logs. | User filters by date, item, or flag; app queries shared DB and displays rows; “Delete” removes user_item or log. |
| Settings/account | Manage profile, plan, and data. | User edits display name, sees WorkOS email, manages plan status, and can export or delete personal data. |
| Billing | Subscribe, cancel, and view invoices. | User clicks “Upgrade”, Stripe checkout opens, webhook updates subscription status; cancel button calls Stripe cancel and app downgrades. |
| Disclaimer/help | State limits and plain-language guidance. | User sees “not medical advice”, how scoring works, and support email; no dead links. |

Data model:

All app tables live in the shared iMac-hosted Postgres database, namespaced by app prefix `ft_`. The app connects via env config; disconnecting the app from the shared database stops the app from using it, but the app code remains intact. There is no per-app database.

| Table | Columns | Purpose | Seed data |
|---|---|---|---|
| `ft_users` | id, workos_user_id, email, display_name, plan_status, created_at | Maps WorkOS user to app profile and plan status. | None; created on first sign-in. |
| `ft_items` | id, name, flags_json, score, concern_text, safer_swap, source_type, created_at | Stores public item database and user-added items. | 15 seed items from table above. |
| `ft_rules` | id, flag_name, score_value, description | Stores risk-score rules. | +1 rows for ultra-processed, additives, plastic packaging, high sugar, inflammatory ingredients. |
| `ft_keyword_rules` | id, keyword, flag_name | Stores keyword-to-flag mapping. | Seed rows from keyword map. |
| `ft_user_items` | id, user_id, item_id, saved_at, notes | Stores saved items per user. | None. |
| `ft_swaps` | id, user_id, item_id, swap_text, start_date, status, completed_at | Stores chosen swaps and plan status. | None. |
| `ft_plans` | id, user_id, week_start, created_at | Stores weekly swap plans. | None. |
| `ft_plan_steps` | id, plan_id, item_id, swap_text, due_date, status | Stores steps inside a weekly plan. | None. |
| `ft_feeling_logs` | id, user_id, swap_id, energy, digestion, skin, mood, note, logged_at | Stores feeling tracker entries. | None. |
| `ft_subscriptions` | id, user_id, stripe_subscription_id, stripe_customer_id, status, price, started_at, ended_at | Tracks app-side Stripe subscription state. | None. |

Browser-local storage is not used for product persistence; only transient UI state such as search text may remain in the browser. All user data, rules, items, swaps, logs, and subscription status are stored in the shared database.

Auth:

- Sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Callback URL: `https://food-toxin-awakening.local/auth/callback`.
- Visitor: can view landing, sample dataset, pricing, and disclaimer.
- Signed-in free user: can search, view limited sample items, save up to 5 items, create 1 swap plan, and log up to 3 feeling entries.
- Paying user: gets full item database, unlimited saved items, weekly swap plans, full feeling-tracker history, and export.
- Starter kit handles session, redirect, and user creation; app tables store app-specific profile and plan status.
- Feature gating checks `ft_users.plan_status` and `ft_subscriptions.status` before allowing paid actions.

Billing:

- Stripe is the only billing provider, built into the factory Laravel starter kit.
- Stripe product: Food and Toxin Awakening Pilot; price: $9/mo.
- Free plan: limited sample dataset, limited saved items, limited logs.
- Pilot plan: full item database, unlimited saved items, weekly plans, full history, export.
- On subscribe: Stripe checkout completes, webhook updates `ft_subscriptions`, app unlocks paid features immediately.
- On cancel: Stripe webhook sets status to canceled, app downgrades to free, existing data remains available for review.
- On failed payment: Stripe retry logic runs; after grace period app downgrades to free and shows billing page.
- Stripe products, prices, and webhook secret are per-app; WorkOS is shared.

Hosting:

- Live URL per app: `https://food-toxin-awakening.local` served live from the iMac.
- Laravel app runs live on the iMac; shared Postgres database is on the same machine.
- Env-driven config: `DATABASE_URL`, `WORKOS_CALLBACK_URL`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`, `APP_URL`.
- No hard-coded URLs; redirect/callback and database connection are read from env.
- Stripe webhook endpoint: `https://food-toxin-awakening.local/billing/stripe/webhook`.
- Migrations run against the shared Postgres database; seeders load rules, keyword map, and sample items.
- If the app is disconnected from the shared database, the app remains deployed but cannot use shared data until reconnected.

What the real build adds:

- Real accounts through WorkOS instead of a static page.
- Shared Postgres persistence instead of localStorage.
- Stripe subscription flow instead of manual outside-page payment.
- Multiple pages: dashboard, lookup, item detail, swap plan, tracker, history, settings, billing.
- Server-side rule engine using stored rules and keyword tables.
- Seed data and rule tables shipped with migrations.
- Pilot billing and subscription status visible in the app.
- Every button performs a real action: save item, create swap, log feeling, subscribe, cancel, export, or delete.
- Feature gating prevents free users from accessing paid plans, full history, or export.
- The app is usable end to end: sign in, search, save, swap, log, pay, cancel, and review history.

Monetization:

- Buyer: Maya, 34, a parent in the Den with fatigue, brain fog, digestive issues, and skin problems who wants practical food and toxin swaps.
- Price: $9/mo, labelled proposal if unverified.
- What paying adds beyond the free app: the full item database, weekly swap plans, and feeling-tracker history saved in the shared database.
- First paid test: Maya signs a pilot and pays $9/mo through Stripe by Nov 28, 2026.

Success check:

One named pilot customer, Maya, signs a pilot and pays $9/mo through Stripe, chooses one swap from the seed dataset, and logs a feeling change within 7 days.

Key metrics:
- Secondary usage signals only: 30% of users choose a swap.
- Secondary usage signals only: 20% return to log how they feel.
- Secondary usage signals only: users describe the tool as “simple,” “useful,” and “actionable.”

Preproduction branding: Clear Plate

- App name: Clear Plate.
- Logo/mark direction: A simple plate outline with a fork and a small leaf; the plate is open, not a shield, and the fork points to a swap.
- Logo geometry: circular plate, three fork tines, one leaf in the upper right, no text inside the mark.
- Color palette: Sage `#2E5A44`, Clay `#D97757`, Oat `#F3E8D8`, Ink `#1F2937`.
- Typography pairing: Fraunces for headings, Inter for UI text.
- Voice/tone: Plain, calm, practical, and non-fearful; the app says “watch this” and “try this swap,” not “danger” or “diagnosis.”
- Theme config: starter kit theme uses these colors, fonts, and logo direction; no image files are required for the PRD.
- Brand fit: warm kitchen/plate identity for a parent trying to make one practical swap, distinct from generic dashboard apps.
