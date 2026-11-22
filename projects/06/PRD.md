# PRD — #06 Day-2 operations and upkeep

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none; the static demo is narrowed to a real manual Day-2 operations app that is buildable, sellable, and shippable.

Source thesis: "build for day 2, not day 0. Anyone can launch an app in a weekend now. But how can you keep it running, fix the mess, and grow it for 3 years."

Stack fit:
- Laravel starter kit with WorkOS auth and Stripe billing.
- Auth uses the shared Albert Pass WorkOS application; this app registers only its callback/redirect URL.
- Stripe is per-app with its own products, prices, and webhook secret.
- Hosting is a live URL served live from the iMac.
- Data lives in the shared iMac-hosted Postgres database, namespaced `day2_`.
- No Cloudflare Pages, Workers, Functions, or D1.
- No live telemetry; manual capture, CSV import, and stored status only.

Problem:
- Builders launch apps quickly but lack a simple operating system for maintenance, reliability, and growth.
- The product is a manual Day-2 operations dashboard for issue capture, triage, metrics, status, and patch logging.

User:
- Solo founder, indie hacker, or small team that has shipped an MVP and needs a lightweight operating system for the next 3 years.

Core loop:
1. Capture: founder enters issues, errors, feedback, status, and CSV metrics into the app.
2. Triage: server applies keyword rules and scoring rules to rank issues.
3. Ship: founder assigns owner, marks resolved, and records patch notes.

## App scope
- This is a real multi-page Laravel app, not a static prototype.
- Every button and field does something real: no stubs, no placeholders, no "coming soon" pages, no dead buttons.
- Free users can use core capture and triage; paid users unlock unlimited capture, export, and review.

## App pages

| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the app and routes users to sign-in. | CTA opens WorkOS sign-in; no demo login or stub content. |
| Sign-in | WorkOS authentication. | User signs in through Albert Pass, account is created or matched, redirect goes to Dashboard. |
| Dashboard/home | Shows current workspace status, top 5 issues, recent metrics, and quick add forms. | Add issue saves to `day2_issues`; add status saves to `day2_status_events`; CSV paste saves to `day2_metrics`; top issues are server-ranked by score. |
| Issues | Create, edit, delete, and classify issues. | Title, type, severity, impact, effort, status, owner, and notes are saved; score is computed server-side. |
| Triage queue | Shows ranked issues and lets founder act on them. | Filters by type/status; Mark resolved updates status; Assign owner updates owner; Ship patch creates `day2_patches` row. |
| Metrics | Stores CSV-imported metrics and manual metric rows. | CSV paste validates accepted columns, stores rows, renders table, and allows row delete. |
| Status | Records app status and deploy/error history. | Status, last deploy date, and error count are saved as events; dashboard shows latest event. |
| Patch log | Records shipped fixes. | Each patch links to an issue, stores patch note and shipped date, and appears on dashboard. |
| Review request | Captures the paid ops review queue. | Paid user clicks Request review; app stores workspace, issue queue, and metrics snapshot in `day2_review_requests`. |
| Settings/account | Manages workspace and account. | Rename workspace, delete workspace, export CSV from stored data when entitled, and view current plan. |
| Billing | Stripe checkout and plan status. | User selects plan, Stripe payment creates entitlement, dashboard unlocks features, failed payment shows retry. |

## Data model
- All tables live in the shared iMac-hosted Postgres database, namespaced by app as `day2_`.
- The app connects via `DATABASE_URL` env config; disconnecting stops DB use but does not lose the app.
- Browser stores only WorkOS session cookies and transient form state; no localStorage persistence.
- Seed data ships on day one: Glenride Notes workspace, sample issues, sample metrics, keyword rules, scoring rules.
- There is no per-app database; the shared database is the only persistence layer.

| Table | Columns | Stores |
|---|---|---|
| `day2_workspaces` | id, user_id, name, app_name, status, last_deploy_date, error_count, created_at, updated_at | one founder app workspace |
| `day2_issues` | id, workspace_id, title, type, severity, impact, effort, score, status, owner_name, notes, created_at, updated_at | captured issues, errors, and feedback |
| `day2_metrics` | id, workspace_id, date, active_users, retention, conversion, churn, source, created_at | CSV-imported and manual metrics rows |
| `day2_status_events` | id, workspace_id, status, last_deploy_date, error_count, created_at | status history |
| `day2_patches` | id, workspace_id, issue_id, patch_note, shipped_at, created_at | shipped fixes linked to issues |
| `day2_keyword_rules` | id, type, keyword, created_at | keyword classification rules |
| `day2_scoring_rules` | id, field, label, value, created_at | severity, impact, and effort scoring values |
| `day2_entitlements` | id, user_id, plan, status, purchased_at, refunded_at, created_at | Stripe plan access |
| `day2_review_requests` | id, workspace_id, user_id, status, created_at | paid ops review queue snapshots |

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view Landing and Sign-in.
- Signed-in free user: can create one workspace, add up to 5 issues, view top 5 issues, add status, add patch, and paste up to 10 metric rows.
- Paying Starter user: unlimited issues, unlimited metrics, patch log, status history, and CSV export.
- Paying Ops Review user: all Starter features plus review request and prioritized fix list export.
- No multi-user permissions; owner is a text field.
- Signed-in users cannot access another user's workspace data.

## Billing

| Plan | Price | Stripe behavior | Access |
|---|---:|---|---|
| Free | $0 | No Stripe charge | Limited manual capture and dashboard |
| Day-2 Starter | $49 one-time | Stripe payment intent creates entitlement | Unlimited issues, metrics, patch log, status history, export |
| Ops Review | $374.50 one-time | Stripe payment intent creates entitlement and review request | All Starter features plus review request and prioritized fix list export |

- On subscribe: Stripe payment succeeds, entitlement row is created, user is redirected to Dashboard with unlocked features.
- On cancel/refund: Stripe refund is recorded, entitlement status becomes refunded, and access reverts to Free.
- On failed payment: no entitlement is created, Billing page shows retry, and dashboard remains limited.
- Stripe is the only billing provider; WorkOS is the only auth provider.

## Hosting
- Each app has a live URL served live from the iMac.
- The Laravel app runs live on the iMac.
- The shared Postgres database runs on the same iMac and is reached through env config.
- Env-driven config; no hard-coded URLs.
- If the app stops pointing at the shared database, the app remains deployed but cannot read or write app data.
- The starter kit handles the database connection and app routing.

## What the real build adds
- Server persistence in the shared Postgres database instead of localStorage.
- WorkOS sign-in and account creation.
- Stripe billing and plan entitlements.
- Server-side keyword classification and scoring.
- CSV parsing, validation, and storage.
- Status history and patch log tables.
- CSV export from stored data.
- Review request capture for the paid ops review.
- Seed data and rule tables for day-one use.
- Workspace-scoped issue, metric, status, and patch views.
- Billing-gated feature limits enforced by entitlement rows.

## Validation and error handling
- Issue title is required; severity, impact, and effort must match the scoring table.
- CSV rows with missing or malformed columns are rejected with an inline error message.
- Status events require a status value; deploy date and error count are optional.
- Patch notes are required when marking an issue resolved through Ship patch.
- Failed Stripe payment does not create an entitlement and shows a retry button.
- Database connection failure shows a clear app error page, not a silent failure.

## Monetization
- Buyer: Maya, a solo founder who just shipped a notes app MVP.
- Price: $49 one-time for the Day-2 Ops starter plan; $374.50 for a one-week ops review.
- What paying adds beyond the free app: Stripe checkout unlocks unlimited issue capture, CSV metrics import, patch log, status history, export, and a review request; the $374.50 review includes D'Vaughn's review of the founder's real issue queue and a prioritized fix list.
- First paid test: Maya buys the $49 starter plan by Nov 28, 2026, or signs a pilot for the $374.50 one-week ops review by Nov 28, 2026.

## Distribution
- D'Vaughn's X/Threads via the bot only, then the Glenride audience; first named customer: Maya.

## Success check
- One founder buys the $49 starter plan or signs a pilot for the $374.50 one-week ops review, and can name the one fix they shipped from the queue.
- Secondary usage signals, not required: daily dashboard use, issue count, and shipped fixes.

## Explicit rules / seed data
Keyword map:
- bug: crash, error, broken, fails, slow, deploy, login, missing, churn
- improvement: UX, copy, onboarding, navigation, polish, speed, clarity
- experiment: test, variant, funnel, conversion, retention, referral

Scoring table:
- Severity: critical = 3, high = 2, medium = 1, low = 0
- Impact: revenue = 3, retention = 2, usability = 1, nice-to-have = 0
- Effort: low = 0, medium = 1, high = 2
- Score = severity * 3 + impact * 2 - effort
- Queue sorted by score descending.

CSV-paste rule:
- Accepted columns: date, active_users, retention, conversion, churn
- Pasted rows are parsed, validated, and stored in `day2_metrics`.
- No live data is fetched.

Manual log form:
- Fields: issue, severity, status, owner
- Saved to `day2_issues` in the shared database.

Sample dataset table:

| Issue | Type | Severity | Impact | Effort | Score | Status | Owner |
|---|---|---:|---:|---:|---:|---|---|
| Login button crashes on Safari | bug | 3 | 3 | 1 | 14 | open | Maya |
| Onboarding copy unclear | improvement | 2 | 2 | 1 | 9 | open | Maya |
| Test referral banner | experiment | 1 | 2 | 2 | 5 | open | Maya |
| Dashboard metrics missing | bug | 2 | 1 | 1 | 7 | open | Maya |
| Churn spike in week 2 | bug | 3 | 2 | 2 | 11 | open | Maya |

Sample metrics table:

| date | active_users | retention | conversion | churn |
|---|---:|---:|---:|---:|
| 2026-11-20 | 120 | 38% | 4% | 12% |
| 2026-11-21 | 132 | 41% | 5% | 10% |

Seed data:
- Glenride Notes workspace with status “up”, last deploy “2026-11-20”, error count “3”.
- Sample issues and metrics above.
- Keyword and scoring rules above.

## Preproduction branding: Day-2 Ops
- App name: Day-2 Ops.
- Logo/mark direction: A wrench-shaped calendar page with a checkmark in the corner; the wrench handle forms the number 2.
- Color palette: Rust #B34A27, Slate #2F3A45, Paper #F4F1EA, Signal #E8A33D, Ink #111827.
- Typography: Space Grotesk for headings, IBM Plex Mono for tables and data.
- Voice/tone: practical, calm, slightly dry; speaks like a maintenance checklist, not a growth hack.
- Theme config: starter kit theme uses these colors, fonts, and mark direction; no image files required.
