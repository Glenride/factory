# PRD — #24 Serendipity discovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none — viable as a real app.

Source thesis: "build for finding things you didn't know to search for (algorithms just feed you more of what you clicked yesterday, people miss stumbling onto something totally different)"

## Decided stack
- Built from the factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- The starter kit is referenced as the base; its internals are specified in the starter-kit branch.
- Auth: sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its callback/redirect URL under Albert Pass.
- Billing: Stripe stays per-app with its own Stripe products, prices, and webhook secret.
- Backend: one shared Postgres database hosted on the iMac (Postgres is already running there); app tables are namespaced `serendipity_`.
- Hosting: the app is served live from the iMac at a live URL configured by env.
- No Cloudflare Pages, Workers/Functions, or D1.

## Problem
Current discovery tools optimize for engagement by showing more of what users already clicked. This creates narrow feeds, predictable results, and missed opportunities. People often want to find things they did not know to search for, but existing search and recommendation tools do not create useful serendipity.
The app solves this by drawing a small, rule-based set of unexpected cards from a seeded deck and storing user reactions in the shared database.

## User
A 34-year-old independent consultant in Austin who just lost a client and has 30 minutes to find a tool, article, product, topic, or community that could spark a new offer. They are skeptical of feeds and want a concrete surprise they can act on.
The user wants a short discovery loop, not a feed, not a recommendation engine, and not a social network.

## Core loop
1. User enters a broad interest, mood, or vague question.
2. The app draws 5 cards from the seeded deck using the explicit rules below, never repeating a category more than twice in a row.
3. User reacts with “interesting,” “not for me,” or “save.” The reaction is stored in the shared database and biases the next draw by one rule: saved categories appear less often, not more.
4. Paid users can also draw from weekly card sets and export saved or weekly card sets.

## Explicit draw rules

### Seed deck (20 items)
| Category | Item | Short description | Why unexpected |
|---|---|---|---|
| Tools | One-page project note tool | A tool for turning scattered ideas into one-page plans | Unexpected because it is not a full productivity suite |
| Tools | Client-offer calculator | A simple calculator for pricing a new consulting offer | Unexpected because it connects discovery to revenue |
| Tools | Local bookmark organizer | A tool for grouping saved links by project instead of topic | Unexpected because it reduces feed noise |
| Tools | Prompt-to-outline helper | A tool that turns a vague idea into a short outline | Unexpected because it helps users start without a plan |
| Articles | Why niche communities outperform broad feeds | An article about small communities producing better discovery | Unexpected because it challenges mainstream feed logic |
| Articles | The hidden value of side projects | An article about low-stakes experiments that become offers | Unexpected because it reframes hobby work as strategy |
| Articles | How consultants find new clients without ads | An article about referral loops and niche positioning | Unexpected because it connects discovery to client acquisition |
| Articles | Why people miss useful tools | An article about search behavior and missed opportunities | Unexpected because it explains the problem the app solves |
| Products | Analog planner for consultants | A physical planner for weekly client discovery | Unexpected because it is not digital |
| Products | Micro-consulting offer kit | A product for packaging a small consulting service | Unexpected because it turns discovery into a sellable offer |
| Products | Niche newsletter template | A template for a small audience-focused newsletter | Unexpected because it is a discovery channel, not just content |
| Products | Community event checklist | A checklist for running a small local meetup | Unexpected because it turns online discovery into offline action |
| Topics | Micro-consulting offers | A topic about selling small, specific services | Unexpected because it is narrower than general consulting |
| Topics | Local business discovery | A topic about finding nearby opportunities | Unexpected because it is not a broad online search topic |
| Topics | Side-project monetization | A topic about turning experiments into paid work | Unexpected because it connects curiosity to revenue |
| Topics | Audience-first content | A topic about creating content for a specific person | Unexpected because it opposes mass-feed thinking |
| Communities | Indie tool builders | A community for people building small software tools | Unexpected because it is niche and practical |
| Communities | Local consultant meetups | A community for consultants in one city | Unexpected because it is local, not algorithmic |
| Communities | Newsletter writers | A community for people writing small niche newsletters | Unexpected because it supports discovery through writing |
| Communities | Side-project founders | A community for people testing small products | Unexpected because it is low-stakes but useful |

### Keyword map
| Keyword in prompt | Category boost |
|---|---|
| “tool” | Tools +3 |
| “article” | Articles +3 |
| “product” | Products +3 |
| “topic” | Topics +3 |
| “community” | Communities +3 |
| “lost” | Topics +2 |
| “stuck” | Topics +2 |
| “new” | Tools +2 |
| “money” | Products +2 |
| “people” | Communities +2 |

### Scoring table
| Category state | Weight |
|---|---:|
| Base category weight | 10 |
| Saved category | 5 |
| Interesting category | 7 |
| Not-for-me category | 3 |

### Draw rule
1. Compute each category’s weight using the keyword map and scoring table.
2. Draw 5 cards from the seeded deck.
3. Do not repeat a category more than twice in a row.
4. If no eligible category remains, reset the row constraint and continue drawing.
5. Store reactions, saves, draws, and weekly card sets in the shared database.

## App pages
Every button and field below performs a real action; there are no stubs, placeholders, or “coming soon” pages.
- Landing: shows the thesis, a prompt field, a “Surprise me” button, pricing, and sign-in. Clicking “Surprise me” redirects to WorkOS sign-in; the prompt is preserved in the redirect query string.
- Sign in: WorkOS sign-in page built into the starter kit. After sign-in, the user lands on Dashboard with the prompt from landing if present.
- Dashboard/Home: shows recent draws, saved count, plan status, prompt field, and “Surprise me.” “Surprise me” runs the draw engine, stores the draw, and redirects to Discovery Draw.
- Discovery Draw: shows 5 cards with title, description, category, and why unexpected. “Interesting,” “not for me,” and “save” each store a reaction in `serendipity_reactions`, update category weights for the next draw, and show a confirmation. “Next draw” runs the engine again.
- Saved Items: lists saved items from `serendipity_saved_items`, lets the user remove a saved item, and lets paid users export saved items as CSV or JSON from the database.
- Weekly Card Sets: lists weekly card sets from `serendipity_weekly_sets`. Paid users can open a set, view its cards, and export it. Free users see a “Subscribe” button that opens Billing.
- Draw History: lists past draws with prompt, date, and card categories. Clicking a draw opens the stored Discovery Draw page.
- Settings/Account: shows WorkOS profile fields (read-only), plan status, saved-item export if paid, and sign-out; editable app fields update `serendipity_user_settings`.
- Billing: shows Free and Pilot plans, Stripe subscribe button, current subscription status, invoices, cancel button, and failed-payment status. Subscribe creates a Stripe subscription and updates plan status via Stripe webhook.

## Data model
All app tables live in the shared iMac-hosted Postgres database, namespaced by app with `serendipity_`. The app connects to the shared database via env config; disconnecting means the app stops pointing at it, but the app itself is not lost. There is no per-app database.

| Table | Purpose | Columns |
|---|---|---|
| `serendipity_items` | Stores discovery cards | `id`, `category`, `title`, `description`, `why_unexpected`, `active`, `weekly_set_id`, `created_at`, `updated_at` |
| `serendipity_keywords` | Stores keyword boosts | `id`, `keyword`, `category`, `boost`, `created_at` |
| `serendipity_category_weights` | Stores scoring weights | `id`, `category`, `base_weight`, `saved_weight`, `interesting_weight`, `not_for_me_weight`, `updated_at` |
| `serendipity_draws` | Stores each draw attempt | `id`, `user_id`, `prompt`, `created_at` |
| `serendipity_draw_cards` | Stores cards returned by a draw | `id`, `draw_id`, `item_id`, `position`, `category`, `created_at` |
| `serendipity_reactions` | Stores user reactions | `id`, `user_id`, `item_id`, `reaction`, `created_at` |
| `serendipity_saved_items` | Stores saved cards | `id`, `user_id`, `item_id`, `created_at` |
| `serendipity_weekly_sets` | Stores paid weekly card sets | `id`, `title`, `week_start`, `published_at`, `created_at` |
| `serendipity_weekly_set_items` | Links weekly sets to cards | `id`, `weekly_set_id`, `item_id`, `created_at` |
| `serendipity_user_settings` | Stores app-specific plan and profile state | `id`, `user_id`, `plan`, `subscription_status`, `last_draw_at`, `created_at`, `updated_at` |
| `serendipity_user_category_states` | Stores per-user category bias | `id`, `user_id`, `category`, `saved_count`, `interesting_count`, `not_for_me_count`, `updated_at` |
| `serendipity_export_logs` | Stores export actions | `id`, `user_id`, `export_type`, `created_at` |

Seed data ships on day one: the 20 seed deck items, the keyword map, and the scoring table are inserted by Laravel migrations/seeder into the shared database. Weekly card sets are added manually by the factory as rows in `serendipity_weekly_sets` and `serendipity_weekly_set_items`.
Shared database stores: prompts, draws, draw cards, reactions, saved items, weekly sets, plan status, billing status, export logs, and user category states. Browser local state stores only transient UI state such as the current prompt text before submission; no product data is persisted only in localStorage.

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view Landing, pricing, and sign in; cannot draw, save, export, or view paid weekly sets.
- Signed-in free user: can draw from the base deck, react, save items, view saved items, view draw history, and view plan status.
- Paying user: can draw from base deck plus weekly card sets, export saved items, export weekly card sets, view draw history, and manage billing.

## Billing
- Stripe billing is built into the factory Laravel starter kit.
- Plans: Free and Pilot at $5/mo.
- On subscribe: Stripe creates a subscription, the app sets `plan = pilot` and `subscription_status = active`, and weekly card sets plus export become available.
- On cancel: Stripe marks the subscription canceled, the app sets `subscription_status = canceled`, weekly card sets and export become unavailable, and saved items remain.
- On failed payment: Stripe webhook marks the subscription expired, paid features are disabled, and Billing shows the failed payment status.
- Billing page shows current plan, Stripe subscription status, invoices, cancel button, and re-subscribe button.

## Hosting
- The app is served live from the iMac at a live URL per app using the factory Laravel starter kit.
- The shared Postgres database is on the same iMac and is reached through env config.
- The app’s Laravel routes, controllers, migrations, and seeder live in the app repo and point to the shared database.
- The starter kit handles WorkOS auth and Stripe billing integration.
- Env-driven config supplies the live URL, database connection, WorkOS callback URL, and Stripe webhook secret; no hard-coded URLs are used.

## What the real build adds
- Server-side draw engine using stored rules and seed data.
- WorkOS authentication and user-specific draws, reactions, and saves.
- Stripe subscription billing and plan gating.
- Weekly card sets stored in the shared database and shown to paid users.
- Saved-item and weekly-set export endpoints.
- Shared Postgres persistence instead of localStorage-only state.
- Laravel migrations, seeder, env config, and starter-kit theme config.
- Real app pages instead of a single static prototype page.
- Draw history and export logs stored in the shared database.

## Not in scope
- No external feeds, search engine integration, chatbot, mobile app, infinite feed, analytics dashboard, large recommendation model, social sharing, or multi-user collaboration.
- No localStorage-only persistence; all product data is stored in the shared database.
- No static demo behavior; the static page is only the design reference.
- No Cloudflare Pages, Workers/Functions, or D1.
- No non-Stripe billing provider.

## Monetization
- Buyer: Maya, a named Den member and independent consultant in Austin; primary model is a $5/mo subscription pilot.
- Price: $5/mo (proposal, unverified).
- What paying adds beyond the free app: the free app already contains the full 20-card seeded deck; the paid pilot adds weekly card sets stored in the app, saved-list export, and weekly card-set export.
- First paid test: Maya pays $5/mo through Stripe for a 30-day pilot by Dec 21, 2026, in exchange for weekly card-set access and saved-list export.

## Distribution
First channel: D’Vaughn’s Threads/X bot. First named customer/community: the Den, D’Vaughn’s inner circle, as pilot users.

## Success check
Maya signs a $5/mo pilot agreement within 30 days, with payment handled through Stripe. Usage counts are secondary.

## Preproduction branding: Stumble Deck
- App name: Stumble Deck.
- Logo/mark direction: a stack of five cards with one card tilted out of the stack and a small compass needle pointing off-axis.
- Color palette: Moss `#2F6B55`, Amber `#F2A654`, Ink `#22313A`, Paper `#F7F4EF`, Plum `#7A4E72`.
- Typography pairing: Fraunces for headings, IBM Plex Sans for body and UI labels.
- Voice/tone: curious, concrete, and low-hype; the app says “try this” instead of “optimize your feed.”
- Brand application: the starter kit theme config uses these colors, fonts, and mark direction; no image files are required.
- Brand fit: the identity feels like a practical discovery deck for consultants, not a generic feed app.
