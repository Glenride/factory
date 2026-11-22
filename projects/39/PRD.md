# PRD — #39 Attention-span recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none — this is viable as a real app on the decided stack.

Source thesis: "build for the death of the attention span. Smart adults can't even sit through a movie without checking their phone or finish a book anymore, and they're starting to hate themselves for it."

## Real app thesis
- Problem: Smart adults want to finish movies, books, articles, and podcasts, but attention drifts and they feel guilty.
- User: Adults 25-45 who own content but cannot finish it; concrete buyer: Maya, 32, marketing manager.
- Core loop: pick one thing, run a focus session, log distractions, end with a saved reflection and next action.
- Scope: real Laravel app with WorkOS sign-in, Stripe checkout, shared Postgres persistence, and a paid pack; no external blocking, no AI, no social feed.

## App pages
No stubs, placeholders, or dead buttons.
| Page | What it does | How it works end to end |
|---|---|---|
| Landing | Explains the app and invites sign-in. | Shows problem, sample session preview, sign-in button; no session can be saved without WorkOS sign-in. |
| Sign-in | Signs users in through Albert Pass WorkOS. | WorkOS redirects to app callback; starter kit creates or updates `attention_repair_users`; user lands on dashboard. |
| Dashboard/home | Shows the user's current focus target and recent sessions. | Reads latest completed sessions from shared DB; shows pack status; "Start session" creates a session row and opens focus session. |
| Focus session | Runs the focus timer and distraction log. | User selects content type/duration; timer updates UI; "I checked my phone" and "I got distracted" increment `distraction_count`; progress bar uses elapsed/total; "End session" saves completed session and reflection. |
| Session history | Lists saved sessions and lets the user inspect or delete them. | Queries `attention_repair_sessions` for the signed-in user; filters by content type and date; delete removes the session row; export CSV downloads rows from DB. |
| Pack | Shows the paid finish-a-book pack and lets the user apply pack templates. | If `attention_repair_pack_purchases.status = paid`, pack items are visible; "Start this template" creates a session with preset duration and pack item reference. |
| Settings/account | Lets the user manage profile and session preferences. | Updates WorkOS-linked profile fields, default content type, default duration, distraction button labels; saves to `attention_repair_users` and `attention_repair_settings`. |
| Billing | Shows plan status and Stripe checkout. | Free users see pack price; Stripe Checkout creates payment; webhook updates purchase status; receipts and refund status are shown from Stripe webhook data. |

## Data model
- Shared database: all app tables live in the shared iMac-hosted Postgres database, namespaced by `attention_repair_`.
- Browser-local state: only transient timer UI state while a session is open; completed sessions, purchases, pack items, and settings are stored server-side.
- Env config: app connects via `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `APP_URL`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`, and WorkOS redirect config; disconnecting env stops the app from using the shared DB but does not delete the app.
| Table | Stores | Columns |
|---|---|---|
| attention_repair_users | WorkOS-linked app identity and paid status | id, workos_user_id, email, name, paid_pack, created_at, updated_at |
| attention_repair_sessions | focus sessions | id, user_id, content_type_id, duration_seconds, started_at, ended_at, elapsed_seconds, distraction_count, completed, reflection, pack_item_id, created_at |
| attention_repair_content_types | sample and user-defined content types | id, name, default_duration_minutes, is_sample, created_at |
| attention_repair_pack_items | paid pack templates and checklist items | id, title, type, day, duration_minutes, action, instructions, created_at |
| attention_repair_pack_purchases | Stripe pack purchases | id, user_id, stripe_payment_intent_id, amount_cents, status, purchased_at, refunded_at |
| attention_repair_reflection_rules | end-screen messages | id, min_distractions, max_distractions, message |
| attention_repair_settings | user preferences | id, user_id, default_content_type_id, default_duration_minutes, distraction_label_1, distraction_label_2, created_at |

## Auth
- WorkOS: sign-in uses the shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under it, with no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing, read rules, and see sample data; cannot create or save sessions.
- Signed-in free user: can create sessions, log distractions, view own history, update settings, and view pack status.
- Paid user: can access pack templates, apply pack sessions, export history, and see purchase status.
- Callback: after WorkOS login, the starter kit maps the WorkOS user to `attention_repair_users` and redirects to the app dashboard.

## Billing
- Stripe: billing is Stripe, built into the factory Laravel starter kit; this app uses its own Stripe products, prices, and webhook secret.
| Plan | Price | Stripe behavior | What unlocks |
|---|---|---|---|
| Free | $0 | no Stripe product required | basic focus sessions, history, settings |
| Finish-a-book pack | $19 one-time | Stripe Checkout product `attention_repair_pack` | pack templates, 7-day plan, weekly check-in, export |
- On subscribe/purchase: Stripe webhook marks `attention_repair_pack_purchases.status = paid` and sets `paid_pack = true`.
- On failed payment: purchase status remains `failed`; pack stays locked; user can retry checkout.
- On refund/cancel: Stripe webhook marks purchase `refunded`; pack access is revoked; sessions remain saved.
- No recurring plan: there is no subscription to cancel; refund is the only cancellation path.

## Hosting
| Component | Decided setup |
|---|---|
| Live URL | one live URL per app, served live from the iMac |
| Server | built app runs live on the iMac using the factory Laravel starter kit |
| Database | shared iMac-hosted Postgres database, namespaced by app |
| Config | env-driven; no hard-coded URLs, DB credentials, Stripe keys, or WorkOS redirect values |

## Explicit rules and seed data
| Rule | Implementation |
|---|---|
| Session target | duration entered by user; if blank, use seeded default duration for selected content type |
| Progress | progress = elapsed_seconds / duration_seconds * 100 |
| Distraction log | each tap of "I checked my phone" or "I got distracted" increments `distraction_count` by 1 |
| End screen | reflection selected from `attention_repair_reflection_rules`; sessions_completed = count of completed sessions in DB |
| Pack unlock | pack pages and templates are visible only when Stripe purchase status is paid |

Seed content types:
| Content type | Default duration |
|---|---|
| Movie | 120 min |
| Book chapter | 30 min |
| Article | 15 min |
| Podcast | 45 min |

Reflection rules:
| Distractions logged | End screen message |
|---|---|
| 0 | "You stayed present." |
| 1-3 | "You noticed drift and kept going." |
| 4+ | "You logged drift; next session: 25 min." |

Seed pack items:
| Day | Pack item | Duration | Action |
|---|---|---|---|
| 1 | Chapter 1 | 25 min | Start a 25-minute session and log every distraction |
| 2 | Chapter 2 | 25 min | Reuse the same session target; compare distraction count |
| 3 | Article | 15 min | Finish one article without switching tabs |
| 4 | Podcast | 45 min | Run one longer session with a 25-minute checkpoint |
| 5 | Chapter 3 | 25 min | Apply the 25-minute template and save the reflection |
| 6 | Review | 10 min | Review the week's sessions and choose the next target |
| 7 | Finish | 30 min | Complete one final session and export the history |

## Monetization
- Buyer: Maya, 32, marketing manager, adult 25-45 who owns content but cannot finish it.
- Price: $19 one-time for the "finish a book" pack.
- What paying adds beyond the free app: a 7-day reading plan, 25-minute session templates, a weekly check-in checklist, saved pack sessions, and CSV export.
- First paid test: Maya, or a Den member, pays $19 for the pack by Nov 30, 2026 and completes one 25-minute session with at least one distraction logged.

## Distribution
- First channel: his X/Threads via the bot; first named customer/community: the Den.

## Success check
- One buyer pays $19 for the pack and finishes one session with at least one distraction logged.
- Secondary: `sessions_completed` increases by 1 in the shared database after a completed session.

## What the real build adds
- Server-side persistence: sessions, purchases, pack items, settings, and rules are stored in the shared Postgres database.
- Real sign-in: WorkOS Albert Pass creates a user identity and gates session saving.
- Real billing: Stripe Checkout and webhook unlock the paid pack and record purchase status.
- Real pack content: pack templates are stored as rows and can start sessions directly.
- Real history: users can view, filter, delete, and export saved sessions.
- Real settings: preferences are saved per user and affect future sessions.
- Real branding: theme config applies the app's name, colors, fonts, and voice.
- Real hosting: the app runs live on the iMac with env-driven config and a live URL.

## Preproduction branding: Still Here
- App name: Still Here.
- Logo/mark direction: a steady vertical line with a small dot at the center; the line represents sustained attention, the dot represents the moment of return.
- Color palette:
| Color | Hex | Use |
|---|---|---|
| Ink | #14232C | headings, body text, focus timer |
| Ember | #E45735 | distraction buttons, pack CTA, alerts |
| Paper | #F6F1E8 | page background, cards, calm surfaces |
| Moss | #2E6F57 | progress bar, success states, pack badges |
- Typography pairing: Source Serif 4 for headings and reflections; IBM Plex Sans for UI labels, buttons, and tables.
- Voice/tone: calm, direct, and non-shaming; the app says "notice, log, continue" rather than "fix yourself".
- Brand values are applied through starter kit theme config; no image files are required.
- The brand is calm, adult, and non-gamified; it is intentionally distinct from generic productivity apps.
- This identity is settled before build.

## Buildable stack fit
- Laravel starter kit provides WorkOS auth, Stripe billing, routing, migrations, and theme config.
- Shared iMac Postgres provides persistence; app tables are namespaced by `attention_repair_`.
- Stripe per-app products/prices/webhook secret are allowed; WorkOS is shared Albert Pass only.
- No dead hosting proposal is used.
- No external blocking, AI, social, mobile app, or analytics dashboard is required for the first real app.

## Shippable flow
- A visitor lands on the landing page and clicks sign-in.
- WorkOS Albert Pass authenticates the user and redirects to the dashboard.
- The user starts a focus session, logs distractions, ends the session, and sees a saved reflection.
- The user opens billing, pays $19 through Stripe, and unlocks the pack.
- The user applies a pack template, completes a session, and exports history.

## No dead buttons
- Start session creates a DB row and opens the timer.
- Distraction buttons increment the DB row.
- End session saves completion and reflection.
- Buy pack opens Stripe Checkout.
- Apply template creates a session with preset duration.
- Export CSV generates a file from saved sessions.
- Delete session removes the row from the shared database.
- Update settings saves preferences to the shared database.

## Day-one seed data
- Seed content types: Movie 120 min, Book chapter 30 min, Article 15 min, Podcast 45 min.
- Seed reflection rules: 0, 1-3, 4+ messages as listed above.
- Seed pack items: seven pack rows as listed above.
- Seed Stripe product: `attention_repair_pack` at $19.
- Seed WorkOS callback: app callback URL registered under the shared Albert Pass application.

## Acceptance criteria
- A signed-in user can create a session and see it in history after reload.
- A completed session appears in `attention_repair_sessions` with elapsed time and distraction count.
- A Stripe purchase unlocks pack templates and sets `paid_pack = true`.
- A failed Stripe payment leaves pack locked.
- A refund revokes pack access.
- The app runs live from the iMac with env config pointing to the shared Postgres database.
- The brand appears in the UI through theme config: Still Here, Ink/Ember/Paper/Moss, Source Serif 4/IBM Plex Sans.

## Scope guardrails
- Do not add external app blocking, phone detection, AI coaching, social feeds, gamification, content library, notifications, integrations, chatbot, or multi-user collaboration.
- Do not rely on browser-only persistence for completed sessions.
- Do not create a per-app WorkOS application or per-app database.
- Do not ship a static prototype as the product; the static page is only the design reference.

## First real build slice
- Build landing, sign-in, dashboard, focus session, history, pack, settings, and billing.
- Seed content types, reflection rules, and pack items.
- Connect to shared Postgres via env config.
- Use shared Albert Pass WorkOS callback and Stripe Checkout.
- Apply Still Here branding through starter kit theme config.

## Notes
- The app's tables are namespaced by app in the shared database.
- The app can be disconnected from the shared database by changing env config without losing the app code.
- Stripe stays per-app; WorkOS stays shared.
- The first paid test is a real Stripe payment, not a mock.
