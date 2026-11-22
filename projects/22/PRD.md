# PRD — #22 Return to the physical

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for the return to the physical (screens fill with slop, people crave the real world, the hands on, the local, the analog)"

Open question: The original static prototype is not a real app. The viable real-app slice is a Laravel app on the factory Laravel starter kit with WorkOS auth, Stripe billing, shared iMac Postgres, and a small local action-listing product.

## Decided stack
- Built from the factory Laravel starter kit, which provides WorkOS auth and Stripe billing scaffolding.
- Auth uses the shared Albert Pass WorkOS application; this app registers only its callback/redirect URL.
- Billing uses a per-app Stripe product, price, and webhook secret.
- Backend uses the shared iMac-hosted Postgres database, namespaced by app.
- Hosting is a live URL served from the iMac; env config points to the shared database.
- The app is not lost if it disconnects from the shared database; only the connection stops.

## Monetization
- Buyer: A local Cincinnati business that wants to be featured as a physical action; first pilot buyer: a coffee shop in Over-the-Rhine.
- Price: $25/mo per business listing.
- What paying adds beyond the free app: the business’s action appears in the featured action table for one week, and a promo code unlocks the full 30-action Cincinnati pack for signed-in users.
- First paid test: one Cincinnati coffee shop pays $25/mo for a one-week featured action by Dec 1, 2026.

## Distribution
First channel: D’Vaughn’s X/Threads bot posts; first named customer/community: Cincinnati neighborhood businesses in his network, starting with a coffee shop in Over-the-Rhine.

## Success check
One named Cincinnati business signs a pilot and pays $25/mo for a one-week featured action, or one user buys a $5 Cincinnati pack and completes an action within 24 hours. Secondary signals only: completion rate, repeat visits, and qualitative feedback such as “I actually did something in the world.”

## Core loop in 3 steps
1. The app shows one action from the seeded action table. The user picks a neighborhood and goal keyword.
2. The user accepts, completes it, and records a tiny proof: a photo, note, object, or timestamp saved to the shared database.
3. The app selects the next action using the rule: if neighborhood and goal keyword match, show the first uncompleted matching action; if no match, show the first uncompleted action; if all are completed, show Action ID 1.

## Explicit rules and seed data
### Action seed table
| Action ID | Neighborhood | Goal keyword | Action | Proof | Nearby sample place |
|---|---|---|---|---|---|
| 1 | Over-the-Rhine | walk | Walk 10 minutes along Findlay Street and count three storefronts | timestamp | Findlay Market |
| 2 | Walnut Hills | touch | Touch three objects at a neighborhood library and note their texture | note | Cincinnati Public Library Walnut Hills |
| 3 | Hyde Park | make | Make a 10-minute sketch of a front porch | photo | Hyde Park fountain |
| 4 | Clifton | repair | Repair or tighten one loose door handle at home | photo | Clifton Hardware |
| 5 | Norwood | visit | Visit one local hardware store and ask for one tool recommendation | note | Norwood Hardware |
| 6 | West End | observe | Observe one tree for 5 minutes and write its name if known | note | West End park |
| 7 | Camp Washington | walk | Walk to a nearby mural and photograph it | photo | nearby mural |
| 8 | Eden Park | touch | Touch three leaves from one tree and note their color | note | Eden Park |
| 9 | Mount Adams | make | Fold a paper map of the neighborhood and mark one route | photo | Mount Adams overlook |
| 10 | Covington | share | Share one physical object with a neighbor or coworker | note | Covington Main Street |

### Goal keyword map
| Goal keyword | Action IDs |
|---|---|
| walk | 1, 4, 7 |
| touch | 2, 5, 8 |
| make | 3, 9 |
| repair | 4 |
| visit | 5, 10 |
| observe | 6 |
| share | 10 |

### Featured listing rules
- A paid business listing creates a featured action row with a start date and end date.
- Featured actions appear first on the dashboard only while active.
- Promo codes are stored in the shared database and unlock the 30-action pack for signed-in users.
- The app does not store durable user data in localStorage; all durable state is server-side.

## Feature inventory
| Feature | Page | End-to-end behavior | Data touched | Auth | Billing |
|---|---|---|---|---|---|
| Next action selection | Dashboard | The app queries active actions, filters by neighborhood/goal, excludes completed user actions, and returns the first match. | `app22_actions`, `app22_user_actions`, `app22_goal_keywords` | free signed-in | none |
| Neighborhood/goal filters | Dashboard | Dropdown changes update the query and the displayed action without page reload. | `app22_users`, `app22_actions` | free signed-in | none |
| Mark action done | Dashboard | Button creates a completed user action row and moves to next action. | `app22_user_actions` | free signed-in | none |
| Proof capture | Dashboard | Form saves note, timestamp, or uploaded photo path to the user action row. | `app22_user_actions` | free signed-in | none |
| Action journal | Action journal | Lists all completed actions for the signed-in user from the shared database. | `app22_user_actions`, `app22_actions` | free signed-in | none |
| Promo unlock | Settings/account | User enters code; app validates against `app22_promo_codes` and sets `promo_unlocked`. | `app22_promo_codes`, `app22_users` | free signed-in | none |
| Business listing creation | Business listing | Form creates a draft featured listing and opens Stripe Checkout. | `app22_featured_listings` | business user | Stripe checkout |
| Stripe subscription | Billing | Stripe Checkout creates a $25/mo subscription and webhook updates app plan/listing status. | `app22_users`, `app22_featured_listings`, `app22_billing_events` | business user | Stripe |
| Subscription status | Billing | App reads Stripe subscription state and shows active, inactive, or failed status. | `app22_billing_events` | business user | Stripe |
| Featured action display | Dashboard | Active featured listing appears before seed actions while dates are valid. | `app22_featured_listings`, `app22_actions` | free signed-in | none |
| Account settings | Settings/account | Saves default neighborhood, goal, email, and promo unlock state. | `app22_users` | free signed-in | none |
| Billing management | Billing | Manage subscription link opens Stripe customer portal; retry button creates a new Stripe Checkout. | `app22_billing_events` | business user | Stripe |
| Seed data loading | Landing/Dashboard | Day-one migrations insert 10 actions, goal map, pilot listing, and promo code. | `app22_actions`, `app22_goal_keywords`, `app22_featured_listings`, `app22_promo_codes` | none | none |
| Shared DB disconnect | All pages | If env DB connection is removed, app stops using shared data but remains installed and runnable. | env config | none | none |

## App pages
- Landing: shows the app name, one current action, neighborhood dropdown, goal dropdown, “Sign in” button, and “Start a business listing” button; unauthenticated users can view but not save progress.
- Sign-in: uses the shared Albert Pass WorkOS login flow; after sign-in, redirects to dashboard and creates or updates the app user record.
- Dashboard/home: shows the next action, neighborhood/goal selectors, “Mark done” button, proof form, journal preview, and featured listing banner; each selector updates the next action query in real time.
- Action journal: lists completed actions with proof type, timestamp, note, and optional photo upload; “Add proof” saves to the shared database and updates completion status.
- Settings/account: lets the user set default neighborhood, goal keyword, promo code, and account email; “Unlock pack” validates a promo code and marks the user as unlocked.
- Billing: shows Stripe subscription status, “Subscribe as a business” button, and “Manage subscription” link; Stripe checkout creates a subscription and updates the app’s plan field.
- Business listing: collects business name, neighborhood, action text, proof type, nearby place, promo code, and start/end dates; “Pay and feature” submits Stripe checkout and creates the featured action row.

## Data model
All tables live in the shared iMac-hosted Postgres database and are namespaced with `app22_`.
- `app22_users`: `id`, `workos_user_id`, `email`, `name`, `default_neighborhood`, `default_goal`, `plan`, `promo_unlocked`, `created_at`, `updated_at`.
- `app22_actions`: `id`, `neighborhood`, `goal_keyword`, `action_text`, `proof_type`, `nearby_place`, `is_seed`, `is_pack`, `created_at`.
- `app22_goal_keywords`: `keyword`, `action_ids` as JSON array.
- `app22_user_actions`: `id`, `user_id`, `action_id`, `status`, `completed_at`, `proof_type`, `proof_note`, `proof_photo_path`, `timestamp`.
- `app22_featured_listings`: `id`, `business_name`, `neighborhood`, `action_text`, `proof_type`, `nearby_place`, `promo_code`, `start_date`, `end_date`, `stripe_subscription_id`, `status`.
- `app22_promo_codes`: `id`, `code`, `pack_name`, `active`, `created_at`.
- `app22_billing_events`: `id`, `user_id`, `stripe_event_type`, `stripe_subscription_id`, `amount`, `status`, `created_at`.
Seed data ships on day one: the 10 action rows, the goal keyword map, one pilot featured listing, and one promo code for the 30-action pack.
The app connects to the shared database via env config; disconnecting the app from the shared database stops pointing at it but does not remove the app code.

### Data model constraints
- `workos_user_id` is unique.
- `promo_code` is unique.
- `featured_listings.status` is `draft`, `active`, `inactive`, or `failed`.
- `user_actions.status` is `pending` or `completed`.
- `actions.is_pack` is boolean.
- `billing_events.amount` is stored in cents.

### Seed pack details
- Public seed: 10 actions from the table above.
- Pack seed: 20 additional pack-only actions stored as `is_pack = true`.
- Promo code: `CINCINNATI30`.
- Pilot listing: Over-the-Rhine coffee shop featured for one week.
- Goal map: seeded from the table above.
- Pack actions use the same neighborhoods, goal keywords, and proof types.

## Auth
- Sign-in is through the shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under that one WorkOS application.
- There is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing, sample actions, and pricing; cannot save progress or submit a listing.
- Signed-in free user: can view actions, mark actions done, record proof, set neighborhood/goal, and redeem a promo code if valid.
- Paying business user: can create a featured listing, set dates, attach a promo code, and manage subscription status.

## Billing
Billing is Stripe, built into the factory Laravel starter kit, with per-app Stripe products, prices, and webhook secret.
- Plan: Business Featured Listing, $25/mo.
- Optional user pack: Cincinnati Pack, $5 one-time Stripe Checkout.
- On subscribe: Stripe creates a subscription, the app stores `plan = business`, and the listing becomes active if dates are valid.
- On cancel: Stripe sends cancellation, the app marks the featured listing inactive, and the user returns to free access.
- On failed payment: Stripe sends a failed payment event, the app marks the listing inactive and shows a retry payment button on Billing.

### Stripe product setup
- Stripe product: Business Featured Listing.
- Stripe price: $25/mo recurring.
- Stripe product: Cincinnati Pack.
- Stripe price: $5 one-time.
- Webhook secret is stored in env config.
- Stripe account is per-app, not shared across factory apps.

## Hosting
- Each app has a live URL served live from the iMac.
- The built app runs on the iMac and connects to the shared iMac-hosted Postgres database through env config.
- No hard-coded URLs; base URL, database connection, WorkOS callback, and Stripe webhook are env-driven.

## What the real build adds
- Server-side persistence replaces localStorage-only state.
- WorkOS sign-in replaces anonymous static-page use.
- Stripe billing replaces offline hardcoded paid listings.
- Featured business listings are created, paid for, and displayed from the shared database.
- User progress, proofs, promo unlocks, and billing events are stored in app tables.
- The static prototype remains only as the design reference.

## Build order
1. Create the app from the factory Laravel starter kit.
2. Add `app22_` migrations to the shared iMac Postgres database.
3. Register this app’s callback/redirect URL under Albert Pass WorkOS.
4. Create Stripe products and prices for the business listing and user pack.
5. Seed the action table, goal keyword map, pilot listing, and promo code.
6. Build landing, sign-in, dashboard, journal, settings, billing, and business listing pages.
7. Wire WorkOS sign-in to create or update `app22_users`.
8. Wire action selection, completion, proof capture, and journal display.
9. Wire Stripe Checkout for business listings and optional user packs.
10. Wire Stripe webhooks to update subscription status and billing events.
11. Deploy the app to a live URL on the iMac.
12. Run the first paid pilot with the Over-the-Rhine coffee shop.

## Guardrails
- No infinite feed.
- No gamification badges.
- No AI-generated content farm.
- No complex maps or accounts beyond WorkOS.
- No notifications designed to pull users back into screens.
- No marketplace or payment processing outside Stripe.

## Data flow
- Visitor sees landing data from seeded tables.
- Sign-in creates or updates an `app22_users` record.
- Dashboard queries `app22_actions`, `app22_goal_keywords`, and `app22_user_actions`.
- Proof upload stores the file on the iMac local storage directory and saves the path in the shared database.
- Business listing creates a draft `app22_featured_listings` row.
- Stripe webhook updates `app22_billing_events` and the featured listing status.

## Security and privacy
- WorkOS handles identity; the app stores only the WorkOS user ID and email.
- Stripe handles payment; the app stores subscription IDs and event status.
- Proof photos are stored on the iMac local storage directory and accessible only to the owner.
- Shared database tables are namespaced by app; this app cannot access other apps’ tables.
- Env config contains DB connection, WorkOS callback, and Stripe webhook secret.
- No durable user state is stored in localStorage.

## Testing and acceptance
- Visitor can view landing without sign-in.
- Signed-in user can select neighborhood/goal and see a matching action.
- User can mark an action done and see it in the journal.
- Promo code unlocks the pack for a signed-in user.
- Business can pay $25/mo and the featured action appears.
- Canceling the subscription makes the featured action inactive.
- Failed payment shows a retry button.
- Disconnecting the shared database stops shared data access but does not remove the app.

## Pilot plan
- Week 1: seed 10 actions, goal map, pilot coffee shop listing, and promo code.
- Week 2: invite 20 local users through D’Vaughn’s X/Threads bot.
- Week 3: collect completed actions and proof notes.
- Week 4: measure paid listing, promo unlocks, and completion rate.
- Week 5: decide whether to add a second business listing.
- Week 6: ship the 30-action pack promo to early users.

## Preproduction branding: Handmade Cincinnati
- App name: Handmade Cincinnati.
- Logo/mark direction: a hand-stamped square seal with a thumbprint, a short street line, and a small analog clock face.
- Color palette: Rust `#A8442D`, Paper `#F4F1E8`, Ink `#1F2426`, Moss `#4C7A5C`.
- Typography pairing: serif headings in Georgia or Playfair Display; body text in Inter or IBM Plex Sans.
- Voice/tone: plain, local, and unhurried; the app talks like a neighborhood sign, not a feed.
- Brand application: the starter kit theme config uses these colors, fonts, and voice rules.
- Brand constraint: no image files are required; the mark direction is implemented through CSS/SVG theme tokens.
