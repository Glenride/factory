# PRD — #35 Third places: run clubs, saunas, neighborhood clubs

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none — viable as a real app. The smallest real-app slice is public third-place listings, WorkOS sign-in, RSVP/join persistence, venue-host billing through Stripe, and venue-managed featured listings.

Source thesis: "build for the death of third places (there is almost nowhere left to just hang out without spending $50, which is why run clubs, saunas, and neighborhood clubs are blowing up)"

Problem: People want low-cost, spontaneous places to hang out, but most social spaces require spending money, membership, or planning. Run clubs, saunas, and neighborhood groups are growing because they offer simple, recurring, low-friction connection.

User: Local adults aged 25-45 who want casual social contact without bars, expensive classes, or complicated scheduling. They are often new to a neighborhood, lonely, or tired of “going out” as a paid activity.

Specific user: Maya, 31, Cincinnati, recently moved to Over-the-Rhine, wants a low-cost recurring hangout without bars or $50 outings. She does not pay; the venue or club host pays.

Core loop:
1. A visitor opens the live app and sees nearby third places in Over-the-Rhine, Cincinnati.
2. The visitor filters by free, nearby, recurring, quiet, or active using rules stored in the shared database.
3. A signed-in user taps Join/RSVP, which creates a real RSVP record and increments the place’s join count.
4. A venue host signs in, pays $25/mo through Stripe, and updates a featured listing plus a weekly “what’s on” line.
5. The app shows the featured badge and weekly line only while the venue’s Stripe subscription is active.

App pages:
- Landing: public list of places, filters, featured badge, weekly line, Join/RSVP button, venue sign-in link; filters query `tpf_places` and `tpf_place_rules`; Join button creates `tpf_rsvps` row if signed in.
- Sign-in: WorkOS Albert Pass sign-in page; app registers only its callback/redirect URL under the shared Albert Pass application; after sign-in, user is redirected to dashboard.
- Dashboard/home: signed-in user sees nearby places, own RSVPs, join counts, and venue billing status if the user is a venue host; RSVP buttons update database rows.
- Place detail: full place info, RSVP/join status, bring-a-friend toggle, venue host controls if authorized; toggle saves `bring_friend` on the RSVP row.
- RSVP confirmation: shows confirmation, join count, place time, and option to cancel RSVP; cancel updates `tpf_rsvps.status` to `cancelled`.
- Venue dashboard: venue host edits place name, type, cost, time, distance, recurring, description, featured weekly line; saves to `tpf_places` and `tpf_featured_listings`; shows RSVP counts.
- Venue listing editor: form fields for each place attribute; Save button writes to `tpf_places`; Featured toggle writes to `tpf_featured_listings` only if subscription active.
- Billing: Stripe checkout for Venue Featured plan; shows subscription status, price, next invoice, cancel/renew buttons; Stripe webhooks update `tpf_subscriptions`.
- Settings/account: user edits display name, neighborhood, email, notification preferences; saves to `tpf_users`; shows WorkOS identity and role.
- My RSVPs: list of user RSVPs with place, status, bring-a-friend flag, and cancel button; cancel updates database row.
- Filter results: filtered place list based on selected keyword; filter chips query `tpf_place_rules` and return matching `tpf_places`.
- Venue claim: venue host submits venue name, email, and place ID; app creates `tpf_venue_requests` row and shows pending status until admin approval.
- Subscription success: Stripe success page confirms active subscription, sets featured badge, and links to venue dashboard.
- Cancel confirmation: Stripe cancellation updates subscription status, removes featured badge, hides weekly line, and shows venue dashboard.

Feature behavior:
- Join/RSVP button: disabled for visitors; for signed-in users it creates or updates an RSVP row and displays live join count.
- Filters: each filter chip applies a rule from `tpf_place_rules` and updates the place list from the shared database.
- Featured badge: shown only when `tpf_featured_listings.status` is active and `tpf_subscriptions.status` is active.
- Weekly line: saved in `tpf_featured_listings.weekly_line` and shown on landing and place detail.
- Bring-a-friend toggle: saves `bring_friend = true` on the RSVP row and displays “You are bringing a friend” on dashboard.
- Venue dashboard access: only users whose WorkOS email matches `tpf_venues.email` can edit venue listings.
- Billing buttons: Subscribe opens Stripe checkout; Cancel sends Stripe cancellation request; Retry opens Stripe billing portal.

Data model:
- Shared database: all app tables live in the iMac-hosted Postgres shared database, namespaced by app as `tpf_`; the app connects via env config and can be disconnected from the shared database without losing the app itself.
- `tpf_users`: id, workos_user_id, email, display_name, role, neighborhood, created_at, updated_at; stores app identity, role, and profile fields.
- `tpf_places`: id, name, type, cost, time, distance_miles, recurring, neighborhood, description, featured, weekly_line, created_at, updated_at; stores public listings and venue-managed featured text.
- `tpf_place_rules`: id, keyword, filter_type, filter_value, created_at; stores filter keyword map used by landing filters.
- `tpf_rsvps`: id, place_id, user_id, status, bring_friend, created_at, updated_at; stores real join/RSVP events and bring-a-friend notes.
- `tpf_venues`: id, name, email, host_user_id, place_id, created_at, updated_at; stores venue hosts and the place they manage.
- `tpf_venue_requests`: id, venue_name, email, place_id, status, created_at, updated_at; stores venue claim requests and admin approval status.
- `tpf_subscriptions`: id, venue_id, stripe_customer_id, stripe_subscription_id, plan, status, price_cents, created_at, updated_at; stores Stripe billing state for each venue.
- `tpf_stripe_products`: id, stripe_product_id, stripe_price_id, plan_name, price_cents, created_at; stores per-app Stripe product and price references.
- `tpf_featured_listings`: id, place_id, venue_id, subscription_id, weekly_line, starts_at, ends_at, status, created_at, updated_at; stores paid featured listing state and weekly line.
- `tpf_webhook_events`: id, stripe_event_id, event_type, processed_at, payload_json; stores Stripe webhook events for audit and idempotency.
- `tpf_settings`: id, key, value, created_at, updated_at; stores app-wide settings such as neighborhood name and billing grace period.
- Browser storage: only transient UI state such as selected filter and session cookie; listings, RSVPs, subscriptions, featured state, and venue edits are stored in the shared database.
- Seed data on day one: 5 Over-the-Rhine places, 5 filter rules, 1 venue host record for Cincinnati Run Club, no active subscription.

Seed data:
| Place | Type | Cost | Time | Distance | Recurring | Join counter rule |
|---|---|---:|---|---:|---|---|
| Cincinnati Run Club | Run club | Free | Tue 6:30 pm | 1.2 mi | Weekly | Join count is `COUNT(tpf_rsvps WHERE place_id = 1 AND status = 'joined')`; each Join/RSVP creates one row |
| Cincinnati Sauna Club | Sauna | $10 | Wed 8:00 pm | 2.0 mi | Weekly | Join count is `COUNT(tpf_rsvps WHERE place_id = 2 AND status = 'joined')`; each Join/RSVP creates one row |
| Over-the-Rhine Neighborhood Club | Neighborhood club | Free | Sat 10:00 am | 0.8 mi | Weekly | Join count is `COUNT(tpf_rsvps WHERE place_id = 3 AND status = 'joined')`; each Join/RSVP creates one row |
| Cincinnati Public Library Downtown | Library meetup | Free | Thu 7:00 pm | 1.5 mi | Weekly | Join count is `COUNT(tpf_rsvps WHERE place_id = 4 AND status = 'joined')`; each Join/RSVP creates one row |
| Cincinnati Maker Space Open Night | Maker space | Under $10 | Fri 6:00 pm | 3.0 mi | Weekly | Join count is `COUNT(tpf_rsvps WHERE place_id = 5 AND status = 'joined')`; each Join/RSVP creates one row |

Explicit rules:
- Filter keyword map:
| Keyword | Filter type | Filter value |
|---|---|---|
| Free | cost | Free |
| Nearby | distance_miles | <= 2.0 |
| Recurring | recurring | Weekly |
| Quiet | type | Library meetup, Neighborhood club, Sauna |
| Active | type | Run club, Maker space |
- Featured listing rule: a venue with an active Stripe subscription gets `featured = true`, a visible “Featured” badge, and an editable weekly “what’s on” line stored in `tpf_featured_listings`.
- Bring-a-friend rule: the place detail page has a “Bring a friend” toggle; when checked, the app saves `bring_friend = true` on the user’s RSVP row and shows “You are bringing a friend” on the dashboard.
- Join button rule: the Join button is disabled for visitors; for signed-in users it creates or updates an RSVP row and displays the live join count from the database.
- Venue claim rule: a venue host submits a claim; admin approval creates a `tpf_venues` row and sets the user role to `venue_host`.
- Role rule: WorkOS users with matching venue email are venue hosts; all other signed-in users are free users.

Auth:
- WorkOS: sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its own callback/redirect URL under that one application; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can browse public listings, apply filters, see featured badges, and view join counts.
- Signed-in free user: can RSVP/join a place, toggle bring-a-friend, view own RSVPs, and edit profile settings.
- Paying venue host: can manage a venue listing, update the weekly line, view RSVP counts, and access billing.
- Factory admin: can approve venue claims and set roles in `tpf_users`.
- Session: WorkOS callback creates or updates `tpf_users`; the app stores `workos_user_id` and role in the shared database.
- Callback URL: each app registers only its own callback/redirect URL under the shared Albert Pass WorkOS application.

Billing:
- Stripe is built into the factory Laravel starter kit and stays per-app with its own Stripe products, prices, and webhook secret.
- Plan table:
| Plan | Stripe product | Price | What it unlocks |
|---|---|---:|---|
| Free | none | $0 | browse, RSVP, profile settings |
| Venue Featured | third-place-commons-featured | $25/mo | featured badge, weekly line, venue dashboard, billing portal |
- Subscribe: Stripe checkout creates a subscription; the app marks the venue’s place featured, enables the weekly line editor, and records the subscription in `tpf_subscriptions`.
- Cancel: Stripe sends cancellation; the app sets subscription status to canceled, removes the featured badge, hides the weekly line, and keeps venue and RSVP data.
- Failed payment: Stripe webhook marks the subscription past_due; the featured badge is removed after the grace period; the venue dashboard shows a retry payment button.
- Grace period: 7 days stored in `tpf_settings`; after 7 days past_due, featured status is removed.
- Webhooks: Stripe webhook events update `tpf_subscriptions` and `tpf_featured_listings`; duplicate events are ignored using `tpf_webhook_events`.

Hosting:
- Live URL per app served live from the iMac using the factory Laravel starter kit.
- The Laravel app runs on the iMac and connects to the shared iMac-hosted Postgres database through env config.
- Env config includes `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`, and the shared WorkOS callback URL.
- No hard-coded URLs; the app can be disconnected from the shared database by changing env config without losing the app code.
- The shared database is on the same iMac as the running app; the starter kit handles connection and migration commands.

Build notes:
- App-specific Laravel migrations create the `tpf_` tables in the shared database.
- App-specific controllers implement landing, dashboard, place detail, venue dashboard, settings, and billing pages.
- WorkOS callback is handled by the factory Laravel starter kit using the shared Albert Pass application.
- Stripe webhook endpoint is app-specific and updates subscription and featured-listing state.
- Venue dashboard routes check `tpf_users.role` and `tpf_venues.email` before allowing edits.
- Filter chips read `tpf_place_rules` and query `tpf_places` with matching conditions.
- Join count is derived from `tpf_rsvps` rows with status `joined`.
- Featured badge is derived from active `tpf_subscriptions` and active `tpf_featured_listings`.

Routes:
| Method | Path | What it does |
|---|---|---|
| GET | / | Landing page with public listings and filters |
| GET | /sign-in | WorkOS Albert Pass sign-in entry point |
| GET | /dashboard | Signed-in dashboard with nearby places and RSVPs |
| GET | /places/{id} | Place detail with RSVP controls and venue controls |
| POST | /places/{id}/rsvp | Create or update RSVP for signed-in user |
| POST | /places/{id}/cancel-rsvp | Cancel RSVP and update status |
| POST | /places/{id}/bring-friend | Toggle bring-a-friend flag on RSVP |
| GET | /venue/dashboard | Venue host dashboard for managed listings |
| POST | /venue/listings/{id} | Save venue-managed place fields |
| GET | /billing | Billing page with Stripe subscription status |
| POST | /billing/subscribe | Start Stripe checkout for Venue Featured plan |
| POST | /billing/cancel | Cancel active Stripe subscription |
| GET | /settings | Account settings page |
| POST | /settings | Save user profile settings |

Validation rules:
| Field | Rule |
|---|---|
| Place name | required, 3-80 characters |
| Type | required, one of Run club, Sauna, Neighborhood club, Library meetup, Maker space |
| Cost | required, Free, $10, Under $10, or numeric dollar amount |
| Time | required, weekday plus time |
| Distance | required, 0-10 miles |
| Recurring | required, Weekly or None |
| RSVP status | joined or cancelled |
| Venue email | required, valid email |
| Subscription status | active, past_due, or canceled |
| Featured status | active only when subscription is active |

Testing:
- Visitor sees the 5 seeded Over-the-Rhine places.
- Filter “Free” returns Cincinnati Run Club, Over-the-Rhine Neighborhood Club, and Cincinnati Public Library Downtown.
- Filter “Nearby” returns places with distance 2.0 miles or less.
- Filter “Quiet” returns Library meetup, Neighborhood club, and Sauna places.
- Filter “Active” returns Run club and Maker space places.
- Signed-in user creates an RSVP and the join count increases by 1.
- Venue host with active Stripe subscription sees the Featured badge and weekly line.
- Canceling Stripe subscription removes Featured badge and hides weekly line.
- Failed payment removes Featured badge after the 7-day grace period.
- WorkOS callback creates or updates `tpf_users` and redirects to dashboard.

Deployment:
- Run app migrations against the shared iMac Postgres database.
- Set env variables for app URL, database connection, Stripe keys, and WorkOS callback.
- Register the app callback/redirect URL under the shared Albert Pass WorkOS application.
- Create the app’s Stripe product and price for Venue Featured.
- Seed the 5 places, 5 filter rules, and 1 venue host record.
- Serve the Laravel app live from the iMac.
- Run the Stripe webhook endpoint on the live app.

Monetization:
- Buyer: Cincinnati Run Club, a named Cincinnati venue/host.
- Price: $25/mo per listing.
- What paying adds beyond the free app: a featured listing plus a weekly “what’s on” line, managed by the venue in the venue dashboard.
- First paid test: Cincinnati Run Club signs a pilot and pays $25/mo for a featured listing by December 1, 2026. The visitor does not pay. The venue pays.

Distribution:
First channel: D’Vaughn’s own Cincinnati network; first named customer: Cincinnati Run Club; first visitors: run clubs and the Den.

Success check:
One named Cincinnati venue signs a pilot and pays $25/mo for a featured listing; the app records 3 RSVP/join events in the shared database on the test account. Usage counts are secondary only.

What the real build adds:
- Server-side listings and filters replace hardcoded HTML.
- WorkOS Albert Pass sign-in replaces no accounts.
- Shared Postgres persistence replaces localStorage counters.
- Stripe billing replaces hardcoded featured listings.
- Venue dashboard replaces manual HTML edits.
- RSVP records replace local Join taps.
- Live join counts replace browser-only counters.
- Subscription status controls featured badges and weekly lines.
- Venue claim workflow replaces hardcoded venue ownership.
- Webhook audit replaces manual status checks.

Non-goals:
- No AI recommendations.
- No chat.
- No mobile app.
- No full maps.
- No business partnerships.
- No verification workflow beyond venue claim approval.
- No localStorage-only persistence.
- No static demo-only Join counters.
- No per-app WorkOS application.
- No per-app database.

Preproduction branding: Third Place Commons
- App name: Third Place Commons.
- Logo/mark direction: a rounded porch-bench mark made from three overlapping arcs: a bench, a path, and a doorway, suggesting a place people can sit, walk, and return to.
- Color palette: Porch Amber `#F4B350`, Brick Red `#B23A48`, Deep Teal `#1F5F66`, Cream `#F5EFE6`.
- Typography pairing: Fraunces for headings, IBM Plex Sans for body and UI.
- Voice/tone: neighborly, plain, and unhurried; it talks like a local bulletin board, not a marketplace pitch.
- Brand application: the starter kit theme config uses these colors, fonts, and mark direction; no image files are required for the PRD.
