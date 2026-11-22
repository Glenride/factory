# PRD — #41 Helping people actually own assets

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for people who don't own anything anymore. You rent your apartment, lease your car, stream your music, and subscribe to your software. Anything that helps regular people actually own an asset again wins"

Open question: none; the viable real-app slice is a recurring-expense ownership tracker with WorkOS sign-in, Stripe payment, shared Postgres persistence, and no brokerage/legal/credit features.

## Stack fit
- Buildable on the factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- Uses one shared iMac-hosted Postgres database, namespaced by app.
- No Cloudflare Pages, Workers/Functions, or D1.
- Sellable as a $29 ownership plan and shippable with sign-in, dashboard, billing, and progress tracking.

## Problem
- Regular people pay recurring expenses but rarely build ownership.
- Rent, car leases, software subscriptions, streaming, and equipment rentals create financial fragility.
- The app helps users identify one recurring expense and create a practical ownership path.

## User
- Marcus, 34, renter/gig worker paying $1,200/month rent, $450/month car lease, $30/month software, and $15/month streaming.
- Goal: convert at least one recurring expense into an owned asset within 12 months.
- Constraint: no wealth, technical skill, or large upfront investment required.

## Core loop
1. Add a recurring expense.
2. Apply keyword rules to estimate equity and next action.
3. Track progress and monthly reviews.

## App pages
| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Explains the ownership tracker and previews the calculator. | Calculator fields use seed rules; sign-in button opens Albert Pass WorkOS; saved plans require a signed-in user. |
| Sign-in | Signs users in through the shared Albert Pass WorkOS application. | WorkOS callback creates or updates `ownpath_users`; session redirects to dashboard; no per-app WorkOS client ID or API key. |
| Dashboard/home | Shows ownership score, active expenses, next action, and paid plan status. | Score is calculated from `ownpath_expenses` and `ownpath_plans`; buttons open Expenses, Plan, Progress, Billing. |
| Expenses | Lets user add, edit, and delete recurring expenses. | Save inserts `ownpath_expenses`; edit updates row; delete soft-deletes row; keyword match updates `equity_share` and `next_action`. |
| Ownership plan | Generates a 12-month ownership plan for a selected expense. | Generate creates `ownpath_plans` with estimated equity, score, next action, and checklist status; paid users unlock full checklist and review template. |
| Progress review | Records monthly progress toward ownership. | Add review inserts `ownpath_progress_reviews`; action status updates `ownpath_plan_actions`; dashboard score recalculates. |
| Settings/account | Shows account details, connected expenses, and billing status. | Profile fields update `ownpath_users`; app can be disconnected from shared DB via env config without losing app code. |
| Billing | Shows plans and Stripe checkout. | Free shows basic tracker; $29 Ownership Plan creates Stripe payment intent; webhook grants paid access; retry failed payment reopens checkout. |

## End-to-end feature flows
| Flow | What happens |
|---|---|
| Add expense | User enters expense name, monthly cost, keyword; app matches keyword rule, stores row, updates dashboard. |
| Generate plan | User selects expense; app calculates equity and score, creates plan, creates checklist actions from keyword map. |
| Mark action done | User clicks action; app updates `done` and `completed_at`; progress score recalculates. |
| Add monthly review | User enters month and notes; app stores review and score snapshot; dashboard shows latest review. |
| Pay $29 | User clicks Billing; Stripe checkout creates payment; webhook grants `paid_access`; plan pages unlock. |
| Disconnect app | Env `DATABASE_URL` changed to empty or local; app remains deployed but cannot read shared DB. |

## Data model
- All durable app data lives in the shared iMac-hosted Postgres database, namespaced with `ownpath_`.
- Browser stores only transient form state; no localStorage persistence.
- The app connects to the shared database via `DATABASE_URL`; disconnecting means the app stops pointing at the shared database, but the app itself is not lost.

| Table | Stores | Key columns |
|---|---|---|
| ownpath_users | WorkOS-linked users and paid status | id, workos_user_id, email, name, paid_access, created_at |
| ownpath_expenses | recurring expenses | id, user_id, expense_name, monthly_cost, keyword, equity_share, next_action, active, created_at |
| ownpath_plans | generated ownership plans | id, user_id, expense_id, estimated_equity, ownership_score, next_action, status, created_at |
| ownpath_plan_actions | checklist steps | id, plan_id, action_name, done, completed_at |
| ownpath_progress_reviews | monthly reviews | id, plan_id, month_number, notes, score_snapshot, created_at |
| ownpath_keyword_rules | seed rules | keyword, equity_share, next_action |
| ownpath_sample_expenses | seed examples | expense_name, monthly_cost, keyword, equity_share, estimated_equity, ownership_score, next_action |

Seed data ships on day one: keyword rules, sample expenses, and default checklist actions for each keyword.

## Auth
- Sign-in is through the shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under it.
- There is no per-app WorkOS application, client ID, or API key.

| Role | Allowed actions |
|---|---|
| Visitor | View landing, preview seed calculator, and sign in. |
| Signed-in free user | Add expenses, view basic estimate, save a plan, and see next action. |
| Paying user | Unlock full ownership plan, checklist, monthly progress review, and paid dashboard badges. |

## Billing
- Stripe stays per-app with its own Stripe products, prices, and webhook secret.

| Plan | Price | Stripe behavior |
|---|---:|---|
| Free | $0 | Basic tracker and saved plans. |
| Ownership Plan | $29 one-time | Stripe payment intent grants paid access. |

- On subscribe: Stripe payment intent succeeds, webhook sets `paid_access = true`, and paid pages unlock.
- On cancel: no recurring plan to cancel; if the pilot is configured as a subscription, cancel stops future billing and revokes paid access at period end.
- On failed payment: `paid_access` remains false, free features remain, and Billing page shows retry checkout.

## Hosting
- Live URL: `https://ownpath.glenride.local`, served live from the iMac.
- The Laravel app and shared Postgres database run on the same iMac.

| Component | Where it runs | Config |
|---|---|---|
| Laravel app | iMac | `APP_URL` env |
| Postgres database | iMac shared | `DATABASE_URL` env |
| Stripe | Stripe per app | `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET` env |
| WorkOS | Albert Pass shared | `WORKOS_CALLBACK_URL` env |

- No hard-coded URLs; changing env config disconnects the app from the shared database without losing the app itself.

## Explicit rules and sample data
- Asset keyword map:
| Expense keyword | equity_share |
|---|---:|
| rent, apartment, lease | 10% |
| car, vehicle, lease | 15% |
| software, subscription, SaaS | 20% |
| streaming, media, music | 5% |
| equipment, tool, rental | 25% |
| default | 10% |

- Equity formula: `estimated_equity_after_12_months = monthly_cost × 12 × equity_share`; labelled as an estimate, not a guarantee.
- Ownership-score rule: `ownership_score = min(100, months_of_ownership × 5 + converted_equity_share × 100)`.
- For the initial 12-month estimate, `months_of_ownership = 12` and `converted_equity_share = equity_share`.
- Progress bar rule: `progress_bar_width = ownership_score%`.
- Next-action keyword map:
| Expense keyword | next action |
|---|---|
| rent, apartment, lease | Ask landlord about rent-to-own, shared equity, or lease-to-buy options. |
| car, vehicle, lease | Ask dealer about lease-to-buy, buyout, or resale options. |
| software, subscription, SaaS | Switch to a one-time license, open-source alternative, or owned tool. |
| streaming, media, music | Buy one owned media item, library card, or physical copy. |
| equipment, tool, rental | Buy used equipment or join a tool-sharing group. |
| default | Identify one recurring expense and ask for a buyout, resale, or shared-ownership option. |

- Seed dataset:
| expense | monthly cost | keyword | equity_share | estimated equity after 12 months | ownership score | next action |
|---|---:|---|---:|---:|---:|---|
| Rent | $1,200 | rent | 10% | $1,440 | 70 | Ask landlord about rent-to-own, shared equity, or lease-to-buy options. |
| Car lease | $450 | car | 15% | $810 | 75 | Ask dealer about lease-to-buy, buyout, or resale options. |
| Software subscription | $30 | software | 20% | $720 | 80 | Switch to a one-time license, open-source alternative, or owned tool. |
| Streaming | $15 | streaming | 5% | $90 | 65 | Buy one owned media item, library card, or physical copy. |
| Equipment rental | $120 | equipment | 25% | $360 | 85 | Buy used equipment or join a tool-sharing group. |

## Seed checklist
| Keyword | Default checklist actions |
|---|---|
| rent, apartment, lease | Ask landlord; request lease terms; compare buyout costs; sign option letter. |
| car, vehicle, lease | Ask dealer; request buyout price; compare resale value; schedule inspection. |
| software, subscription, SaaS | Find one-time license; compare open-source alternative; export data; cancel subscription. |
| streaming, media, music | Buy one owned item; use library card; download backup copy; cancel recurring service. |
| equipment, tool, rental | Find used equipment; join tool-sharing group; compare rental vs purchase; store owned tool. |
| default | Identify one recurring expense; ask for buyout, resale, or shared-ownership option. |

## Not in scope
- No real financial transactions, legal contracts, brokerage integration, credit scoring, complex asset valuation, AI recommendations, regulatory compliance features, or native mobile app.

## Monetization
- Buyer: Marcus, a 34-year-old renter/gig worker paying $1,200/month rent and $450/month car lease.
- Price: $29 one-time ownership plan, labelled as a proposal and unverified.
- What paying adds beyond the free app: a full ownership plan with the next action, a paperwork checklist, and a monthly progress review template.
- First paid test: Marcus signs a pilot and pays $29 for the ownership plan by Dec 15, 2026.

## Distribution
- First channel: his X/Threads via the bot only.
- First named customer/community: Den pilot group, starting with Marcus.

## Success check
- One named buyer, Marcus, signs a pilot and pays $29 for the ownership plan, then takes the first action within 30 days.
- Secondary: at least 10 visitors complete the calculator and save a plan in the app.

## What the real build adds
- WorkOS sign-in and user accounts.
- Shared Postgres persistence instead of localStorage.
- Rule tables and seed data.
- Expense CRUD, plan generation, and progress reviews.
- Stripe checkout and paid access.
- Dashboard, settings, and billing pages.
- Hosting on the iMac with env-driven config.

## Acceptance criteria
- A user can sign in through Albert Pass WorkOS.
- A user can add an expense and see a calculated ownership score.
- A user can generate a plan and mark checklist actions done.
- A paying user can pay $29 through Stripe and unlock paid features.
- A free user can use basic tracker features without payment.
- The app can be disconnected from the shared database by changing env config without losing the app itself.

## Preproduction branding: OwnPath
- App name: OwnPath.
- Logo/mark direction: a keyhole cut into a rising bar chart, with the bar forming a path upward.
- Color palette: Rust #C34A36, Slate #2F3B45, Paper #F6F4EF, Moss #4F7A5E.
- Typography pairing: Sora for headings, IBM Plex Mono for numbers and formulas.
- Voice/tone: practical, plain, and encouraging; it talks like a neighborhood tool, not a finance platform.
- Brand values are applied through the starter kit's theme config; no image files are required.
