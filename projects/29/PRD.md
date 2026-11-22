# PRD — #29 Local-only, refuses to scale

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for stuff that only works locally. The internet feels like one giant mall where every city has the exact same coffee shops and trends. Things that refuse to scale are suddenly cool again."

Open question: none — viable real-app slice is a local-only Cincinnati directory with WorkOS sign-in, Stripe featured listings, and shared iMac Postgres.

Stack fit: This app fits the decided stack: factory Laravel starter kit, shared Albert Pass WorkOS auth, per-app Stripe billing, shared iMac Postgres, and iMac-hosted live app.

Scope guardrails:
- This is a real app, not a static prototype.
- The app must run with the factory Laravel starter kit, WorkOS auth, Stripe billing, and shared Postgres.
- No Cloudflare Pages, Workers/Functions, or D1.
- No localStorage-only persistence.
- No mock accounts or fake billing.
- No dead buttons or placeholder pages.
- No recommendation engine.
- No AI generation.
- No marketplace or global search.
- No analytics dashboard.
- No mobile app.
- No per-item public share link.
- No per-app WorkOS application.
- No per-app database.

Viable slice:
- Public local-only directory.
- WorkOS sign-in.
- Saved items.
- Listing submission.
- Stripe featured listing.
- Business dashboard.
- Settings/account.

Problem: The internet flattens culture into repeatable global trends. Users crave things that only make sense in a specific place: a neighborhood bakery, street-specific slang, a local festival, a bus route, a shop that cannot be franchised. Current discovery tools optimize for scale, not locality.

User: A Cincinnati local aged 25–45 who lives in or near a specific neighborhood, wants to feel rooted, and would pay to discover places, rituals, and events that cannot be replicated elsewhere. The buyer is a local Cincinnati business that wants to be found by locals.

Core loop:
1. A user selects a neighborhood from the Cincinnati neighborhood list stored in the shared database.
2. The app shows only items that pass the local-only rule stored in the rule tables.
3. A signed-in user saves an item; the save is written to the shared database.
4. The app shows the item’s “why it only works here” line from the stored item record.
5. A paying business can add a featured listing above free items with a featured story.

Local-only rule:
An item appears only if it meets all three conditions:
- It is tied to a specific Cincinnati place, team, neighborhood, event, or local habit.
- It cannot be delivered, franchised, or meaningfully copied in another city without losing its local meaning.
- It has a concrete location or neighborhood anchor.

Keyword map:
- Include if the item contains: Cincinnati, Reds, Over-the-Rhine, Eden Park, Clifton, Norwood, Covington, Great American Ball Park, neighborhood, local-only, cannot scale, place-bound.
- Exclude if the item contains: nationwide, franchise, global, scalable, online-only, delivery anywhere, generic coffee shop, generic trend.

Seed data:
| # | Item | Location | Why it only works here |
|---|---|---|---|
| 1 | Cincinnati Reds game day at Great American Ball Park | 100 Broadway, Cincinnati, OH 45202 | The game day ritual depends on the local team, stadium, neighborhood traffic, and Cincinnati fans’ shared routine. |
| 2 | Over-the-Rhine street art walk | Over-the-Rhine, Cincinnati, OH 45202 | The murals, blocks, and neighborhood history are specific to Over-the-Rhine; copying the walk elsewhere removes the local context. |
| 3 | Cincinnati Reds pre-game tailgate at Great American Ball Park | Great American Ball Park parking area, Cincinnati, OH 45202 | The tailgate culture is tied to the Reds, the stadium location, and local fans’ game-day habits. |
| 4 | Eden Park neighborhood block party | Eden Park, Cincinnati, OH 45202 | The party depends on the specific street grid, neighbors, and local civic identity of Eden Park. |
| 5 | Cincinnati chili tasting at a local Cincinnati chili spot | Cincinnati, OH 45202 | Cincinnati chili is a local food style tied to Cincinnati’s regional palate and neighborhood habits; it loses meaning when treated as a generic national trend. |

App pages:
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the local-only directory and shows featured listings | Shows public featured items, neighborhood selector, and Sign in button; Sign in redirects to Albert Pass WorkOS and returns to Dashboard. |
| Sign-in | Signs users in through shared Albert Pass WorkOS | Uses the one shared WorkOS application; this app registers only its own callback/redirect URL; after sign-in, the user lands on Dashboard. |
| Dashboard/home | Shows the user’s local-only starting view | Displays featured listings, saved items, neighborhood selector, and public local-only items from the shared database. |
| Neighborhood directory | Filters local-only items by neighborhood | Selecting a neighborhood queries local_only_items and applies include/exclude rule terms from local_only_rule_terms. |
| Item detail | Opens one local-only item | Shows name, location, “why it only works here,” featured status, Save button, and Visit button; Save writes to local_only_saves; Visit opens a plain Google Maps search URL. |
| Saved items | Shows the signed-in user’s saved items | Lists rows from local_only_saves for the current WorkOS user; Remove deletes the save row; clicking an item opens Item detail. |
| Business dashboard | Lets a business manage its featured listing | Shows claimed listings, featured status, subscription status, and featured story editor; Save writes to local_only_items and local_only_featured_listings. |
| Listing submission | Lets a user submit a local-only item | Form fields name, location, neighborhood, why it only works here, and local-only evidence; Submit creates a pending item row and applies rule tables before display. |
| Billing/account | Shows plan and Stripe subscription controls | Displays current plan, Stripe status, Subscribe button, Cancel button, and invoice history; Subscribe creates a Stripe subscription and marks the listing featured. |
| Settings/account | Shows account and app connection status | Displays WorkOS account name, callback URL status, branding theme, and shared-database connection status; env config disconnects the app from the shared database without deleting the app. |

Page rules:
- No page is a stub; every button and field performs a real action.
- Save writes a row to local_only_saves.
- Visit opens a plain Google Maps search URL built from the location string.
- Submit creates a pending item row and applies rule tables before display.
- Subscribe creates a Stripe subscription and marks the listing featured.
- Cancel calls Stripe and removes featured placement at period end.
- Remove deletes the save row.
- Featured badge is derived from Stripe subscription status, not a static label.
- Neighborhood selector filters from local_only_neighborhoods.
- Rule enforcement checks item text against local_only_rule_terms.
- Item detail is opened from the directory; no share button is provided.
- Business dashboard is available only to signed-in users with a business record.

Data model:
- Shared database: all app tables live in the shared iMac-hosted Postgres database, namespaced by app as `local_only_*`.
- Browser local: WorkOS session cookie and transient UI state only; no app data is persisted in localStorage.
- Env config: the app connects to the shared database via env config; disconnecting means the app stops pointing at it, and the app itself is not lost.
- Day-one seed: neighborhoods, 5 items, rule terms, and no saves/businesses/featured listings.
| Table | Columns | Stores | Seed data |
|---|---|---|---|
| local_only_neighborhoods | id, name, slug, is_active, created_at | Cincinnati neighborhoods used for filtering | Over-the-Rhine, Eden Park, Clifton, Norwood, Covington, Downtown |
| local_only_items | id, neighborhood_id, name, location, why_only_works_here, is_featured, featured_story, featured_until, created_at, updated_at | local-only items and featured status | the 5 seed items above |
| local_only_rule_terms | id, term, rule_type, created_at | include/exclude keywords used by the local-only rule | include/exclude terms from Keyword map |
| local_only_saves | id, user_id, item_id, created_at | signed-in user saves | none |
| local_only_businesses | id, user_id, name, contact_email, status, created_at | business accounts that can claim featured listings | none |
| local_only_featured_listings | id, item_id, business_id, stripe_subscription_id, status, featured_story, featured_until, created_at | Stripe-backed featured listing state | none |
| local_only_submission_reviews | id, item_id, reviewer_status, created_at | pending listing review state | none |

Data constraints:
- local_only_items.neighborhood_id references local_only_neighborhoods.id.
- local_only_saves.user_id references the WorkOS user identity stored by the starter kit.
- local_only_featured_listings.item_id references local_only_items.id.
- local_only_featured_listings.business_id references local_only_businesses.id.
- local_only_submission_reviews.item_id references local_only_items.id.
- Featured status is updated by Stripe webhooks, not by manual UI alone.
- Rule terms are seeded from the Keyword map and used by the directory filter.
- A business record is created when a signed-in user submits a listing or claims a featured listing.

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can browse public local-only items, view the local-only rule, and view featured listings.
- Signed-in free user: can save items, view saved items, submit a listing for review, and view their own submission status.
- Paying user: can claim a business listing, edit the featured story, mark a listing featured, and manage Stripe billing.
- No public user profile is created; account settings are private to the signed-in user.
- WorkOS session is stored as a secure app cookie; app data is not stored in browser localStorage.
- Unauthenticated users cannot save, submit, subscribe, or edit listings.

Auth matrix:
| State | Allowed actions |
|---|---|
| Visitor | browse public items, view rule, view featured listings |
| Free signed-in | save, view saves, submit listing, view submission status |
| Paying business | claim listing, edit featured story, subscribe/cancel, manage billing |
| Disconnected DB | app loads but cannot read/write app tables |

Billing:
- Stripe is built into the factory Laravel starter kit and stays per-app with its own Stripe products, prices, and webhook secret.
- Free plan: browse, save, submit listings, no featured placement.
- Featured Listing plan: $25/mo per listing.
- On subscribe: Stripe creates a subscription, the app marks the business’s listing featured, and the featured story appears above free items.
- On cancel: the app removes the featured badge and featured story at the end of the current billing period.
- On failed payment: Stripe marks the subscription past_due, the app hides featured placement, and the listing returns to free visibility until payment succeeds.
- Stripe webhooks update local_only_featured_listings.status and local_only_items.is_featured.
- Billing page shows plan, status, Subscribe, Cancel, and invoice history.
- A business can have only one active featured listing per item.
- If a business has multiple items, each featured item requires its own $25/mo Stripe subscription.

Billing lifecycle:
| Event | Stripe action | App effect |
|---|---|---|
| Subscribe | creates subscription | featured badge and story appear |
| Cancel | subscription canceled | featured badge removed at period end |
| Failed payment | past_due status | featured placement hidden |
| Payment succeeds | active status | featured placement restored |
| Webhook received | updates subscription status | local featured status updated |

Hosting:
- Each app has a live URL served live from the iMac.
- The built app runs live on the iMac using the factory Laravel starter kit.
- The shared Postgres database is on the same iMac.
- All URLs, database connection strings, Stripe keys, and WorkOS callback URLs are env-driven; no hard-coded URLs.
- The app is deployed as a Laravel application, not a static page.
- The app can be disconnected from the shared database by changing env config without losing the app code.
- The app’s callback URL is registered under the shared Albert Pass WorkOS application.

Hosting topology:
| Component | Location | Config |
|---|---|---|
| Laravel app | iMac | live URL per app |
| Postgres database | iMac | shared DB, app tables namespaced |
| WorkOS auth | shared Albert Pass app | app callback URL registered |
| Stripe billing | per-app Stripe account | app-specific products and webhook secret |
| Env config | iMac app environment | DB URL, Stripe keys, WorkOS callback URL |

What the real build adds:
- Real sign-in through shared Albert Pass WorkOS instead of a static page.
- Real stored listings, neighborhoods, rules, saves, and featured listings in the shared iMac Postgres database.
- Real Stripe billing for featured listings.
- Real business dashboard and listing submission workflow.
- Real account settings and subscription status.
- Real rule enforcement from seeded rule tables instead of hardcoded page logic.
- Real multi-page app flow: landing, sign-in, dashboard, directory, item detail, saved items, business dashboard, submission, billing, settings.
- The static prototype remains only as the design reference.

Monetization:
- Buyer: A local Cincinnati business that wants to be found by locals.
- Price: $25/mo per listing.
- What paying adds beyond the free page: a featured listing plus a “why it only works here” story placed above the free local-only items.
- First paid test: one Cincinnati business pays $25/mo for a featured local-only listing by the end of the first prototype week.

Distribution: First channel: D’Vaughn’s Cincinnati network. First named customer or community: Cincinnati local businesses connected through D’Vaughn’s neighborhood network.

Success check: One Cincinnati business pays $25/mo for a featured listing, and 3 visitors save or visit a listed item. Usage counts are secondary only.

Preproduction branding: OnlyHere Cincinnati
- App name: OnlyHere Cincinnati
- Logo/mark direction: A square neighborhood block stamp with a red pin inside a white block; no globe, no generic icon, no coffee cup.
- Color palette: Block Red #C8102E, Brick Brown #7A4F33, Street Slate #334155, Paper White #F8F9FA, Local Green #2E7D32.
- Typography pairing: Archivo Black for headings, IBM Plex Sans for body.
- Voice/tone: Plain, neighborhood-specific, proud but not touristy; it names streets and says “only here.”
- Brand application: the starter kit theme config uses these colors, fonts, and logo direction.
- Brand fit: the identity feels like a Cincinnati neighborhood directory, not a generic marketplace.
- Distinctiveness: the mark uses a block stamp and pin, not a globe, storefront, or abstract SaaS shape.
- Theme config values: primary #C8102E, secondary #7A4F33, neutral #334155, background #F8F9FA, accent #2E7D32.
- Logo usage: the block stamp appears in the header, featured badge, and business dashboard.
- Typography usage: headings use Archivo Black, body and forms use IBM Plex Sans.
- Voice examples: “Only here,” “This works because of the street,” “Not a franchise.”
- Brand guardrail: no generic “modern, clean, blue” styling.
