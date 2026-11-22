# PRD — #11 Skin-in-the-game platform

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static page is not buildable, sellable, or shippable as a real app. The viable slice is a Laravel app on the factory starter kit with WorkOS auth, Stripe billing, and shared Postgres persistence.

Source thesis: "build for skin in the game. The internet is full of free takes and bots. Any platform where people have to put real money, real names, or real work behind what they say wins."

## Problem
- The internet rewards free takes, bots, and low-effort opinions.
- Anonymous claims have no consequence, so credibility is weak.
- A real app needs identity, stored claims, rules, and paid community leagues.

## User
- Prism / the Den community member, age 25–45, creator, investor, or operator.
- The user wants a credible league where claims are scored by rules.
- The user does not want a social network; the user wants stakes, deadlines, and outcomes.

## Core loop
1. A signed-in person posts a claim with a real WorkOS identity and a simulated stake.
2. The claimant defines a verification path: metric, deadline, public artifact, or third-party check.
3. A league owner or member resolves the claim; the app updates points and the leaderboard.

## App pages
| Page | Feature | End-to-end behavior |
|---|---|---|
| Landing | Public leaderboard preview | Loads `skin_claims` and `skin_points` from shared Postgres and shows top public claims. |
| Landing | Sign-in CTA | Opens WorkOS sign-in; after sign-in, redirects to dashboard. |
| Landing | Pricing CTA | Opens billing page; Stripe checkout starts only after WorkOS sign-in. |
| Landing | How it works | Renders the core loop from stored app rules and seed data, not a static mock. |
| Landing | View leaderboard button | Opens leaderboard page filtered to public sample league. |
| Sign-in | WorkOS login | WorkOS returns user ID; app creates or updates `skin_users` row. |
| Sign-in | Redirect after login | Sends user to dashboard or billing page based on intent. |
| Dashboard/home | My claims | Lists claims owned by signed-in user from `skin_claims`. |
| Dashboard/home | League overview | Shows league name, member count, next deadline, and current points. |
| Dashboard/home | Recent resolutions | Lists `skin_resolutions` rows for the selected league. |
| Dashboard/home | New claim button | Opens claim composer with league selected. |
| Claim composer | Claim text field | Saves claim text to `skin_claims.claim_text` when submitted. |
| Claim composer | Stake amount field | Saves simulated stake points to `skin_claims.stake_points`. |
| Claim composer | Deadline field | Saves deadline date to `skin_claims.deadline`. |
| Claim composer | Verification method field | Saves method to `skin_claims.verification_method`. |
| Claim composer | Evidence note field | Saves optional evidence note to `skin_claims.evidence_note` when submitted. |
| Claim composer | Save claim button | Inserts claim row, sets status `pending`, redirects to claim detail. |
| Claim composer | Cancel button | Discards unsaved draft fields in the browser and returns to dashboard. |
| Claim detail | Claim status | Shows status, deadline, verification method, and evidence from `skin_resolutions`. |
| Claim detail | Resolve button | League owner or member selects Correct, False, Pending, or Unresolved; inserts `skin_resolutions` row. |
| Claim detail | Evidence field | Saves verification evidence URL or note to `skin_resolutions.evidence_url`. |
| Claim detail | Edit claim button | Updates `skin_claims` fields if the claimant is the signed-in user. |
| Claim detail | Delete claim button | Soft-deletes claim row and removes it from leaderboard queries. |
| Leaderboard | Points table | Computes leaderboard from `skin_points` and sorts by rules. |
| Leaderboard | Filter by league | Updates query to show only selected league claims. |
| Leaderboard | Filter by status | Updates query to show pending, correct, false, or unresolved claims. |
| Leaderboard | Export CSV button | Generates CSV from current leaderboard query and downloads it. |
| League settings | League name | Updates `skin_leagues.name` and slug. |
| League settings | Invite member | Adds `skin_members` row for WorkOS user. |
| League settings | Remove member | Removes `skin_members` row and revokes league access. |
| League settings | Rule editor | Updates `skin_rules` rows for Correct, False, Pending, Unresolved. |
| League settings | Report export | Generates monthly resolution report from `skin_claims` and `skin_resolutions`. |
| Account settings | Profile name | Updates `skin_users.display_name`. |
| Account settings | Sign out | Ends WorkOS session and returns to landing. |
| Billing | Subscribe button | Creates Stripe subscription, creates or links a private league, and updates `skin_subscriptions`. |
| Billing | Cancel subscription | Cancels Stripe subscription and sets `skin_subscriptions.status` to `cancelled`. |
| Billing | Billing history | Shows Stripe subscription status and next billing date. |
| Billing | Payment status | Shows paid, failed, or cancelled state from Stripe webhook data. |

## Data model
All app tables live in the shared iMac-hosted Postgres database, namespaced with `skin_`. The app connects to the shared database via env config; disconnecting means the app stops pointing at the shared database, but the app itself is not lost. There is no per-app database.

| Table | Columns | What it stores |
|---|---|---|
| `skin_users` | id, workos_id, email, display_name, role, created_at | WorkOS user identity and app role. |
| `skin_leagues` | id, name, slug, owner_workos_id, stripe_customer_id, status, created_at | Community leagues and billing state. |
| `skin_members` | id, league_id, workos_id, role, joined_at | League membership and permissions. |
| `skin_claims` | id, league_id, claim_text, claimant_workos_id, stake_points, deadline, verification_method, evidence_note, status, deleted_at, created_at | Claims, stakes, deadlines, verification paths, optional notes, and soft-delete state. |
| `skin_resolutions` | id, claim_id, outcome, evidence_url, resolved_at | Correct, False, Pending, or Unresolved outcomes. |
| `skin_points` | id, workos_id, league_id, points, updated_at | Current leaderboard points per user per league. |
| `skin_rules` | id, outcome, points, created_at | Scoring rules used by leaderboard updates. |
| `skin_subscriptions` | id, league_id, stripe_subscription_id, stripe_customer_id, plan, status, created_at | Stripe subscription status for paid leagues. |
| `skin_reports` | id, league_id, period_start, period_end, created_at, csv_url | Saved monthly resolution report metadata. |
| `skin_claim_events` | id, claim_id, event_type, actor_workos_id, created_at | Audit trail for claim creation, edit, resolve, and delete. |

Shared database stores: users, leagues, members, claims, resolutions, points, rules, subscriptions, reports, and claim events. Browser local state stores only WorkOS session cookie, UI filters, and unsaved claim draft fields. Seed data ships on day one as Laravel migration seed rows.

## Auth
Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key. WorkOS provides the real name identity. The starter kit handles WorkOS session and user mapping.

| Role | Access |
|---|---|
| Visitor | Can view public leaderboard, sample claims, and pricing. |
| Signed-in free user | Can submit claims to the public sample league and view own claims. |
| Paying league owner | Can create a private community league, invite members, edit rules, resolve claims, and export reports. |
| Paying league member | Can submit claims, view league leaderboard, and add evidence when resolving claims. |
| Cancelled league | Can view league data read-only; cannot create new claims or edit rules. |

## Billing
Stripe billing is built into the factory Laravel starter kit. Billing uses Stripe only. Stripe products, prices, and webhook secret are per-app.

| Plan | Price | What it unlocks | Stripe behavior |
|---|---:|---|---|
| Free public league | $0 | Public sample league and leaderboard | No Stripe subscription. |
| Community League | $49/mo | Private league, custom rules, member invites, monthly report | Stripe subscription created and stored in `skin_subscriptions`. |
| Pilot League | $49/mo | Same as Community League for first named community test | Stripe subscription created for Prism / the Den pilot. |

On subscribe: Stripe creates a subscription, the app marks the league as paid, and paid features become available. On cancel: Stripe cancels the subscription, the app sets `skin_subscriptions.status` to `cancelled`, and private league features become read-only. On failed payment: Stripe retries according to its billing settings; the app shows a billing alert and disables paid features until payment succeeds.

## Hosting
- Each app gets a live URL served live from the iMac by the factory Laravel starter kit.
- The app runs live on the iMac, and the shared Postgres database is on the same iMac.
- The app connects to the shared iMac-hosted Postgres database through env config.
- URLs are env-driven; no hard-coded URLs.
- The app remains deployable even if the shared database connection is removed; it simply stops reading and writing app data.
- The shared Postgres database is hosted on the iMac and is not a per-app database.
- The app does not use Cloudflare Pages, Workers/Functions, or D1.
- The app uses the starter kit’s built-in WorkOS auth and Stripe billing integration.

## What the real build adds
- WorkOS sign-in replaces anonymous claim posting.
- Stripe billing replaces the static pricing proposal.
- Shared Postgres replaces browser-only persistence.
- Multi-user leagues replace a single-device demo.
- Server-side leaderboard calculation replaces hardcoded page logic.
- Claim detail pages replace a flat list.
- League settings replace a static template.
- Billing pages replace a mock pricing section.
- Monthly report export replaces a static sample report.
- Rule tables replace hardcoded scoring text.
- Seed data becomes real stored rows, not page-only examples.
- Real WorkOS names replace anonymous claim names.
- Stripe subscriptions replace a proposed payment without a payment rail.
- Shared database persistence replaces localStorage-only storage.
- Account settings replace a static profile mock.

## Rules and seed data
Explicit rule for leaderboard updates:
| Outcome | Simulated points |
|---|---:|
| Correct | +100 |
| False | -100 |
| Pending | 0 |
| Unresolved after deadline | -50 |

Leaderboard sorting rule:
1. Highest simulated points first.
2. If tied, more resolved claims first.
3. If still tied, earlier deadline first.
4. If still tied, claim posted earlier first.

Verification path fields:
- Metric: numeric target such as users, revenue, or posts.
- Deadline: date used to mark unresolved claims.
- Public artifact: URL, screenshot, commit log, or signed list.
- Third-party check: named external source or community reviewer.

Seed claims shipped on day one:
| Claim | Name | Simulated stake | Deadline | Verification method | Status | Points |
|---|---|---:|---|---|---|---:|
| “This product will hit 10k users by June.” | Naomi | 50 points | June 30 | Public analytics screenshot | Correct | +100 |
| “This creator will publish 12 videos this month.” | D'Vaughn | 30 points | Nov 30 | Public video list | False | -100 |
| “This community will sign 3 pilot members.” | Prism | 40 points | Dec 15 | Signed pilot list | Pending | 0 |
| “This app will ship a working leaderboard by Dec 1.” | Den | 25 points | Dec 1 | GitHub commit log | Pending | 0 |
| “This league will resolve 10 claims by Dec 31.” | Den | 35 points | Dec 31 | Resolution report | Pending | 0 |

## Monetization
- Buyer: Prism / the Den community or creator group that wants credible predictions.
- Price: $49/mo per community league.
- What paying adds beyond the free app: a private community league with stored claims, WorkOS identities, Stripe billing, custom rules, member invites, and a monthly resolution report.
- First paid test: Prism / the Den pays $49/mo to run a sample league by Dec 15, 2026.
- Billing provider: Stripe, built into the factory Laravel starter kit.
- Auth provider: WorkOS, built into the factory Laravel starter kit.
- Free tier: public sample league with seeded claims and leaderboard.
- Paid tier: private league with rules, members, reports, and Stripe subscription.

## Distribution
First channel: his X/Threads via the bot only. First named community: Prism / the Den.

## Success check
One named community, Prism / the Den, signs a pilot and pays $49/mo for a real community league; the app contains 5 seed claims with simulated stakes and 2 resolved outcomes. Usage counts are secondary.

## Preproduction branding: Stake Ledger
- App name: Stake Ledger.
- Logo/mark direction: a ledger seal: a square ledger line with a coin-shaped seal and a checkmark.
- Color palette: Ink #111827, Brass #C9A227, Parchment #F6F4EA, Signal Red #B3261E, Slate #374151.
- Typography pairing: Space Grotesk for headings, IBM Plex Mono for numbers and claim text.
- Voice/tone: plain, accountable, ledger-like; no hype, no gamified fluff.
- Brand application: the starter kit theme config uses these colors, fonts, and mark direction; no image files are required.
- Distinctiveness: the brand reads as a public ledger with stakes, not a generic dashboard.
- Buyer fit: the brand is credible for community operators, creators, and investors.
- Theme config values: primary Ink, accent Brass, background Parchment, alert Signal Red, secondary Slate.
- Identity rule: every app in the factory must have its own settled identity before build.
