# PRD — #16 Small-market tools for lobster fishermen

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for markets too small to matter before (500 lobster fishermen was never worth a team, now it's a real business if you can figure out what to build value to add to these fishermen lives!)"

Open question: The original static prototype is not shippable because it has no accounts, server, database, or payment. Narrowed real-app slice: a factory Laravel starter kit app with shared Albert Pass WorkOS auth, Stripe billing, shared iMac-hosted Postgres, trip logging, rule engine, recommendations, CSV export, and billing.

## Stack fit
- Backend: factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- Auth: shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its callback/redirect URL under it.
- Database: shared iMac-hosted Postgres; app tables are namespaced `lobster_*`; connected via env config.
- Hosting: live URL served live from the iMac by the factory Laravel starter kit; shared Postgres is on the same iMac.
- Billing: Stripe stays per app with its own Stripe products, prices, and webhook secret.
- Scope: trip logging, rule engine, season logbook, gear issues, market prices, CSV export, Stripe billing.
- Not buildable as original static page: no accounts, no server, no payment.

Problem: 500 independent lobster fishermen are too small for traditional vendors to serve, but they face repeated, costly problems: wasted trips, gear failures, poor market timing, weather uncertainty, and fragmented local knowledge. A tiny, focused product can create real value if it helps them make better daily decisions.

User: Independent lobster fishermen in coastal communities, mostly 30–65, mobile-first, low tolerance for complex software, seasonal income, practical and time-constrained. Concrete user: a 45-year-old independent lobster fisherman who just lost $150 on a wasted trip because of a trap leak and would pay $5/mo to avoid another gear failure or bad market timing.

Core loop in 3 steps:
1. Fisherman logs a trip in under 30 seconds: location, catch, gear issues, weather, and market price.
2. The app applies stored rules and gives one clear recommendation: where to fish, what gear to fix, or when to sell.
3. Fisherman records the outcome in the shared database; the app shows saved trip history and season totals.

## App pages
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Shows app name, problem, pricing, WorkOS sign-in, and public sample recommendation. | Landing reads seeded sample trips from shared DB and renders a recommendation without login. |
| Sign-in | WorkOS sign-in page. | WorkOS redirects back to the starter kit, creates or updates the user, and routes to Dashboard/home. |
| Dashboard/home | Shows today’s top 3 recommendations, last 5 trips, season totals, open gear issues, and estimated savings. | Dashboard queries `lobster_trips`, `lobster_recommendations`, and `lobster_gear_issues` for the signed-in user’s season. |
| Trip log | Trip entry form. | Date, location, weather, catch count, gear issue, market price, notes, and outcome fields save to `lobster_trips`, run the rule engine, create recommendation rows, and redirect to Trip detail. |
| Trip detail | Shows one trip and its recommendation. | Edit, mark outcome, add gear issue, and delete buttons update `lobster_trips`, `lobster_gear_issues`, and `lobster_recommendations` in the shared database. |
| Recommendations | Lists season recommendations. | Filters by weather, gear issue, catch, market price, and risk; each row links to its trip and shows the rule that fired. |
| Gear issues | Lists gear issues and lets user mark them fixed. | Adding or fixing a gear issue updates `lobster_gear_issues`, changes future rule matching, and refreshes recommendations. |
| Market prices | Records and displays market price per trip. | Price entry updates `lobster_trips` and `lobster_market_prices`; recommendation calculations use the stored price. |
| Season logbook | Shows trips for the selected season. | Free users see up to 5 trips; paying users see the full season; filters by month, location, weather, and gear issue calculate totals and savings from stored trip rows. |
| Review requests | Shows paid review requests and owner notes. | Request button creates a `lobster_reviews` row; project owner/admin note updates the row; user sees the note in Season logbook. |
| Export | Generates CSV for the selected season. | Export button creates a CSV from trips, recommendations, gear issues, and savings, stores the request in `lobster_exports`, and starts download. |
| Settings/account | Shows WorkOS account, role, co-op, season dates, and plan status. | Changing season dates updates `lobster_profiles`; profile fields persist in the shared database. |
| Billing | Shows Stripe plan options, current plan, invoices, and billing status. | Subscribe buttons create Stripe subscriptions; cancel and failed-payment states update `lobster_billing_events` and app plan status. |

## Data model
All app tables live in the shared iMac-hosted Postgres database, namespaced `lobster_*`; the app connects via env config, and disconnecting means the app stops pointing at the shared database without losing the app itself. There is no per-app database.

| Table | Purpose | Columns |
|---|---|---|
| `lobster_profiles` | Stores app-specific user profile, role, and season settings. | user_id, workos_user_id, display_name, email, role, co_op_name, season_start, season_end, plan_status, last_recommendation_run_at |
| `lobster_trips` | Stores each logged trip. | trip_id, user_id, trip_date, location, weather, catch_count, gear_issue_type, market_price, notes, outcome, created_at, updated_at |
| `lobster_gear_issues` | Stores gear issues linked to trips. | gear_issue_id, trip_id, issue_type, severity, fixed_at, notes |
| `lobster_market_prices` | Stores market price entries for trips. | price_id, trip_id, price_per_lb, source_note, recorded_at |
| `lobster_rules` | Stores recommendation rules. | rule_id, weather_condition, catch_threshold, gear_issue_condition, market_price_threshold, recommendation_text, risk_warning, estimated_savings, priority |
| `lobster_recommendations` | Stores generated recommendations. | recommendation_id, trip_id, rule_id, recommendation_text, risk_warning, estimated_savings, created_at, shown_on_dashboard |
| `lobster_reviews` | Stores quarterly review requests and owner notes. | review_id, user_id, requested_at, owner_note, reviewed_at, status |
| `lobster_exports` | Stores CSV export requests. | export_id, user_id, season, file_name, created_at, download_count |
| `lobster_billing_events` | Stores Stripe subscription status and events. | event_id, stripe_event_id, user_id, plan, status, amount, created_at, next_charge_at |

Seed data ships on day one: the rule table below, the sample trips below, and a default Harbor Lobster Co-op season.
Browser stores only session cookies and transient form state; trip history, recommendations, billing status, and exports are stored in the shared database.

## Auth
Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride). This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key. Project owner/admin is a WorkOS user flagged as admin in `lobster_profiles.role`.

| Role | Can do | Cannot do |
|---|---|---|
| Visitor | View landing page, pricing, and public sample recommendation. | Log trips, view personal history, export CSV, or access billing. |
| Signed-in free user | Create profile, log up to 5 trips, view recommendations, view gear issues, view limited season logbook, and request a quarterly review. | Export CSV, view full paid review notes, log more than 5 trips, or access paid billing features. |
| Paying user | Log unlimited trips, export CSV, view full season logbook, access quarterly review notes, and manage Stripe billing. | None beyond paid features. |
| Project owner/admin | Add review notes, manage seeded rules, view billing events, and mark reviews complete. | None beyond admin features. |

## Billing
Stripe is built into the factory Laravel starter kit and stays per app.

| Plan | Price | What it unlocks | On subscribe | On cancel | On failed payment |
|---|---:|---|---|---|---|
| Free account | $0 | Trip logging, recommendations, gear issues, limited season logbook, review request. | No Stripe subscription created. | Not applicable. | Not applicable. |
| Monthly plan | $5/mo | Unlimited trips, CSV export, full season logbook, quarterly review notes. | Stripe subscription created; app sets plan_status to paid and unlocks paid features. | Stripe cancels subscription; app keeps data and disables paid features after current billing period ends. | Stripe webhook marks unpaid; app shows billing notice and disables paid features after 7-day grace period. |
| Season plan | $49/season | Unlimited trips, CSV export, full season logbook, quarterly review notes. | Stripe subscription created; app sets plan_status to paid and unlocks paid features. | Stripe cancels subscription; app keeps data and disables paid features after current billing period ends. | Stripe webhook marks unpaid; app shows billing notice and disables paid features after 7-day grace period. |

## Hosting
- Each app gets a live URL served live from the iMac by the factory Laravel starter kit.
- The shared Postgres database is hosted on the same iMac.
- The app connects to the shared database through env config.
- Disconnecting the app from the shared database means it stops pointing at it; the app itself is not lost.
- WorkOS auth and Stripe billing are handled by the starter kit; URLs are env-driven, not hard-coded.

## What the real build adds
- Real accounts: shared Albert Pass WorkOS sign-in replaces the static no-login page.
- Real persistence: trips, recommendations, gear issues, exports, and billing events are stored in the shared iMac Postgres database.
- Real rule engine: stored rules run against each trip and create recommendation rows.
- Real billing: Stripe plans, subscriptions, invoices, and failed-payment handling replace manual payment.
- Real export: CSV download is generated from stored season data.
- Real review workflow: paid users can request a quarterly review and the project owner adds review notes in the app.

## Monetization
- Buyer: independent lobster fishermen in Harbor Lobster Co-op, starting with co-op members.
- Price: $5/mo or $49/season.
- What paying adds beyond the free app: a full season logbook saved in the shared database, a downloadable CSV export, and a manual quarterly recommendation review by the project owner.
- First paid test: Harbor Lobster Co-op signs a pilot and pays $49/season for 5 members by Dec 15, 2026.

## Distribution
First channel: Harbor Lobster Co-op dock bulletin and in-person pilot meeting; first named customer/community: Harbor Lobster Co-op.

## Success check
- Primary: 5 independent lobster fishermen pay $5/mo for the first month by Dec 15, 2026, and one reports a saved trip or an avoided gear failure.
- Secondary usage counts only: 20 fishermen open the app within 2 weeks; 10 report saved time or money; 5 return for a second trip.

## Rules and sample data
### Rule table seeded into `lobster_rules`
| Weather | Catch | Gear issue | Market price | Rule-based recommendation | Risk warning | Estimated savings |
|---|---:|---|---:|---|---|---:|
| Clear | 20+ | None | $12/lb or higher | Return to same location and sell today | Low | $120 |
| Clear | 15+ | None | $8/lb or lower | Hold catch for 24 hours if storage permits | Storage risk | $80 |
| Clear | 10 or less | None | $12/lb or higher | Try sample alternate location: Harbor A | Low catch risk | $60 |
| Rain/wind | 10 or less | None | $8/lb or lower | Do not fish; wait for a better weather window | Low catch risk | $50 |
| Rain/wind | 15+ | Trap leak | $8/lb or lower | Fix trap before next trip; delay sale | High gear failure risk | $150 |
| Clear | 15+ | Bait shortage | $12/lb or higher | Restock bait before next trip; sell today | Medium bait shortage risk | $100 |

Top 3 recommendation display rule:
1. If a gear issue is entered, show the gear recommendation first.
2. If market price is $12/lb or higher, show “sell today” as the second recommendation.
3. If weather is rain/wind and catch is 10 or less, show “wait for better weather” as the third recommendation.

### Seed sample dataset
| Trip | Weather | Catch | Gear issue | Market price | Recommendation | Estimated savings |
|---|---|---:|---|---:|---|---:|
| Trip 1 | Clear | 22 | None | $14/lb | Return to same location and sell today | $120 |
| Trip 2 | Rain/wind | 8 | Trap leak | $7/lb | Fix trap before next trip and delay sale | $150 |
| Trip 3 | Clear | 18 | Bait shortage | $13/lb | Restock bait before next trip and sell today | $100 |

Peer benchmark sample line: “In the seeded sample dataset, trips with gear issues before departure had lower catch.” This is sample text only, not live peer data.

## Feature behavior
- Trip save: the form validates weather, catch count, and market price; if valid, it inserts a trip row, runs matching rules, inserts recommendation rows, and redirects to Trip detail.
- Rule engine: rules are stored in `lobster_rules`; the engine matches weather, catch, gear issue, and market price, then applies the top 3 display rule.
- Dashboard: top 3 recommendations are selected by priority and shown with risk warning and estimated savings.
- Gear issue: a gear issue entered on a trip creates a `lobster_gear_issues` row; marking it fixed updates the row and removes it from future gear-first recommendations.
- Market price: price entry updates `lobster_market_prices` and the trip row; recommendation calculations use the stored price.
- Export: the Export button builds a CSV from the selected season’s trips, recommendations, gear issues, and savings; the download is served by the Laravel app.
- Review: a paid user can request a quarterly review; the project owner/admin adds an owner note in `lobster_reviews`, and the user sees it on the Season logbook page.
- Billing sync: Stripe webhooks update `lobster_billing_events`; the app reads plan_status to show paid or free features.

## Acceptance criteria
- A user can sign in with the shared Albert Pass WorkOS application and reach Dashboard/home.
- A saved trip creates recommendation rows in the shared iMac-hosted Postgres database.
- The dashboard shows the top 3 recommendations using the stored rule table.
- A paying user can export a CSV from the selected season.
- A Stripe subscription unlocks paid features immediately.
- A canceled Stripe subscription keeps trip data but disables paid features after the billing period ends.
- A failed Stripe payment disables paid features after the 7-day grace period.
- Seed rules and sample trips produce the sample recommendations shown in the PRD.
- The app can be disconnected from the shared database via env config without losing the app code.
- The app runs live from the iMac and serves a live URL.
- A project owner/admin can add a review note to a paid review request.

## Edge cases
- Missing weather: the app requires weather before saving a trip and shows a validation error.
- Missing market price: the app saves the trip, skips market-price rules, and shows a warning that market recommendations are unavailable.
- Duplicate trip: the app allows duplicate date/location but shows a duplicate warning.
- No season dates: the app defaults to the current calendar year and lets the user edit season dates in Settings.
- Stripe webhook delay: the app shows the last known billing status and refreshes when Stripe sends the event.
- Shared DB unavailable: the app shows a connection error, keeps its code, and does not lose app files.
- Free user exceeds trip limit: the Trip log form blocks saving and shows an upgrade prompt.
- Paid user cancels mid-season: paid features remain available until the current billing period ends.

## Build checklist
- Create `lobster_*` migrations in the shared iMac-hosted Postgres database.
- Seed rules, sample trips, and the default Harbor Lobster Co-op season.
- Add the app callback/redirect URL under the shared Albert Pass WorkOS application.
- Add WorkOS auth routes and user profile sync.
- Add Stripe products, prices, subscription buttons, and webhook handling.
- Add trip form, rule engine, and recommendation display.
- Add gear issue, market price, season logbook, review requests, and CSV export pages.
- Add settings/account and billing pages.
- Add admin role checks for review notes and rule management.
- Apply the Dock Decision branding values in the starter kit theme config.

## Preproduction branding: Dock Decision
- App name: Dock Decision.
- Logo/mark direction: a lobster trap buoy with a decision arrow pointing from a trap to a dock; the mark is simple, dockside, and readable at small sizes.
- Color palette: Harbor Slate #1F3A4D, Tide Amber #E8B23C, Foam White #F7F4EF, Rust #B6533D, and Deep Dock #122431.
- Typography pairing: Space Grotesk for headings and IBM Plex Sans for body text.
- Voice/tone: plain, practical, and dockside; the app speaks like a trusted co-op helper, not a tech dashboard.
- Brand application: the starter kit theme config uses these colors, fonts, and the mark direction; no image files are required for the PRD.
