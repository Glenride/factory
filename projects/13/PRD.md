# PRD — #13 Exit ramp from fake email jobs

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none — viable as a real app on the factory Laravel starter kit.

Viability: buildable on Laravel + shared Albert Pass WorkOS + Stripe + shared iMac Postgres; sellable to named buyer; shippable with sign-in, audit, paid plan, review.

Source thesis: "build for the end of fake email jobs (half of corporate America knows their job is theater, build the exit ramp for people who want to do real work)"

Design reference: the existing static prototype page remains the visual reference, not the product.

## Stack
- Backend: factory Laravel starter kit.
- Auth: shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- Billing: Stripe per app, with its own Stripe products, prices, and webhook secret.
- Database: one shared Postgres database hosted on the iMac; this app’s tables are namespaced with `exit_ramp_`.
- Hosting: live URL served live from the iMac.

## App pages
- Landing: explains the problem, shows sample score from seed rules, and offers "Start audit" and "View sample"; "Start audit" redirects to Sign-in if unsigned or to Audit if signed in; "View sample" opens Sample audit.
- Sign-in: WorkOS sign-in through the shared Albert Pass application; this app registers only its own callback/redirect URL under Albert Pass; after sign-in, redirects to Dashboard.
- Sample audit: loads seed audit rows from `exit_ramp_audit_samples`, shows fake-work score, top patterns, and chosen deliverable; "Start audit" redirects to Audit or Sign-in.
- Dashboard/home: shows current audit status, fake-work score, top patterns, exit plan status, artifact status, and review status; buttons open Audit, Exit plan, Artifact, Billing, Settings, and Audit history.
- Audit: 7-day task table with day, task text, and category dropdown; Add task saves to shared DB; Delete task removes row; Save audit computes score and patterns; Export creates exit plan draft.
- Exit plan: shows fake-work score, top 3 theater patterns, chosen deliverable, skill, role, and next actions; Export creates copyable summary; Unlock starts Stripe checkout for $99.
- Artifact: fields for title, type, description, URL, and status; Save stores artifact; Submit for review creates review request if paid review order exists, otherwise redirects to Billing.
- Review request: shows artifact, review status, and schedule request; Submit sends request to review queue if paid review order exists, otherwise redirects to Billing.
- Audit history: lists saved audits; Open audit loads audit; Delete audit removes audit and tasks.
- Settings/account: shows WorkOS profile, plan status, audit history, and logout; Save updates profile fields; logout ends WorkOS session.
- Billing: Stripe checkout for $99 exit plan and $126 review; shows plan status; Buy buttons create Stripe orders; Retry repeats Stripe checkout; failed payment shows retry.
- Review queue: staff-only page showing paid review requests, artifact details, and status; Accept, Mark complete, and Add note buttons update review status in shared DB.

## Feature behavior
- Audit save validates at least one task and stores each task row in the shared database.
- Score calculation uses the fake-work score rule and stores the result on the audit row.
- Pattern detection matches task text against keyword rules and stores the matched pattern per task.
- Top patterns are chosen by pattern count; ties are broken by keyword priority.
- Exit plan generation maps the top pattern to deliverable, skill, and role from the mapping table.
- Export renders a copyable summary from the stored exit plan.
- Unlock creates a Stripe order and changes the exit plan status to unlocked.
- Artifact submission stores the artifact and creates a review request only if the user has a paid review order.
- Review queue updates review status and notes in the shared database.
- Staff-only review queue access is enforced by app role stored in `exit_ramp_profiles`.

## Rules and seed data
Fake-work score rule:

| Category | Score |
|---|---:|
| real | 0 |
| theater | 1 |
| unclear | 0.5 |

Fake-work score = sum of task scores / number of tasks × 100.

Theater pattern keyword map:

| Keyword in task | Theater pattern |
|---|---|
| status update | status theater |
| alignment meeting | meeting theater |
| dashboard metrics | dashboard theater |
| email chain | email theater |
| visibility deck | visibility theater |
| approval workflow | approval theater |
| metrics | metrics theater |

If a task contains multiple keywords, the first matching row is used. If no keyword matches, the task is treated as unclear unless the user manually marks it.

Exit ramp mapping table:

| Top theater pattern | Chosen real deliverable | Skill to learn | Role to target |
|---|---|---|---|
| status theater | one-page outcome brief showing business result | outcome writing | operations manager |
| meeting theater | 15-minute decision memo with owner and deadline | decision design | product manager |
| dashboard theater | customer problem map with one metric that changes behavior | metric design | analytics manager |
| email theater | single-threaded action tracker with owners and due dates | process design | operations manager |
| visibility theater | portfolio artifact: before/after case study | storytelling | product manager |
| approval theater | decision log with criteria and outcomes | governance | operations manager |

Sample dataset seed:

| Day | Task | Category |
|---|---|---|
| 1 | Send weekly status update to leadership | theater |
| 2 | Attend alignment meeting | theater |
| 3 | Update dashboard metrics | theater |
| 4 | Email chain about ticket | theater |
| 5 | Review approval workflow | unclear |
| 6 | Build customer churn dashboard | real |
| 7 | Write customer problem map | real |

Sample output from seed dataset:
- Fake-work score: 45.7%
- Top 3 theater patterns: status theater, meeting theater, dashboard theater
- Chosen real deliverable: one-page outcome brief
- Skill to learn: outcome writing
- Role to target: operations manager

## Data model
- Shared database: one Postgres database hosted on the iMac; this app’s tables are namespaced with `exit_ramp_`.
- Connection: the app connects to the shared database via env config; disconnecting means the app stops pointing at it, but the app itself is not lost.
- No per-app database: all app data lives in the shared iMac-hosted Postgres database.
- Browser storage: only transient form state and session cookies; audit data is not persisted in localStorage.
- `exit_ramp_rules`: stores keyword/pattern rules; columns: id, keyword, pattern, priority, created_at.
- `exit_ramp_deliverables`: stores pattern-to-deliverable mappings; columns: id, pattern, deliverable, skill, role, created_at.
- `exit_ramp_audits`: stores each user audit; columns: id, user_id, week_start, status, fake_work_score, top_patterns_json, created_at, updated_at.
- `exit_ramp_audit_tasks`: stores audit task rows; columns: id, audit_id, day, task_text, category, pattern, score, created_at.
- `exit_ramp_exit_plans`: stores generated exit plans; columns: id, audit_id, user_id, deliverable, skill, role, summary, status, unlocked_at, created_at.
- `exit_ramp_artifacts`: stores proof artifacts; columns: id, user_id, exit_plan_id, title, type, description, url, status, created_at.
- `exit_ramp_orders`: stores Stripe orders; columns: id, user_id, stripe_order_id, plan, amount, status, created_at.
- `exit_ramp_reviews`: stores review requests; columns: id, user_id, artifact_id, order_id, status, scheduled_at, notes, created_at.
- `exit_ramp_profiles`: stores app-specific user role and plan status; columns: id, workos_user_id, email, name, role, plan_status, created_at, updated_at.
- `exit_ramp_audit_samples`: stores public sample audit rows; columns: id, day, task_text, category, pattern, score, created_at.
- `exit_ramp_settings`: stores app-level configuration values; columns: id, key, value, created_at.
- `exit_ramp_review_notes`: stores staff notes attached to reviews; columns: id, review_id, note, created_at.
- Seed data: 7 keyword rules, 6 deliverable mappings, and the 7 sample audit tasks above ship on day one.

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing, sample score, and pricing; cannot save audits or unlock plans.
- Signed-in free user: can create an audit, compute score, view draft exit plan, and create an artifact draft.
- Paying user: can unlock the full exit plan, export it, submit an artifact for review, and schedule a review.
- Staff role: can view the review queue and update review status.
- Session rules: WorkOS session controls access; app role is stored in `exit_ramp_profiles`.
- Role check: protected pages require a WorkOS session and the matching app role.

## Billing
- Stripe billing is built into the factory Laravel starter kit.
- Free plan: audit, score, draft exit plan, artifact draft.
- Exit plan: $99 one-time; unlocks full exit plan, export, and artifact submission.
- Review: $126 one-time per hour; unlocks review request scheduling and staff review queue access.
- On subscribe: Stripe creates an order, unlocks paid features, and records the order in `exit_ramp_orders`.
- On cancel: there is no recurring plan; if a subscription is added later, cancel stops future charges and paid features expire at period end.
- On failed payment: no unlock occurs, the user sees a retry button, and the order remains pending.
- Refund: refund reverses unlock and marks review request as cancelled.
- Stripe webhook: updates order status when payment succeeds or fails.

## Hosting
- Each app gets a live URL per app.
- The factory Laravel starter kit runs live on the iMac.
- The app is served live from the iMac, not from a generic unnamed PHP host.
- The shared Postgres database is hosted on the same iMac.
- The app uses the shared iMac-hosted Postgres database via env config.
- No hard-coded URLs are used; app URL, database URL, Stripe config, and WorkOS callback URL are env-driven.
- The app remains deployable even if the shared database connection is removed; it stops pointing at the shared database but the app code remains intact.
- App pages are served by the Laravel app running live on the iMac.

## What the real build adds
- WorkOS authentication through shared Albert Pass replaces the static prototype’s no-login demo.
- Stripe billing replaces the proposal-only pricing with real checkout.
- Shared Postgres persistence replaces localStorage-only demo data.
- Audit CRUD, rule tables, score calculation, pattern detection, and exit plan generation run server-side.
- Artifact storage, review requests, and staff review queue make the paid review real.
- Settings, billing, audit history, and dashboard pages make the product usable after sign-in.
- Laravel migrations create the namespaced tables in the shared database.
- Seeders load the rules, deliverable mappings, and sample audit data.

## Build notes
- Migrations create namespaced tables in the shared iMac database.
- Seeders load rules, deliverable mappings, and sample audit data.
- Controllers handle audit CRUD, plan generation, billing, and review queue.
- Routes expose pages and endpoints for app features.
- Tests cover score calculation, pattern matching, unlock, and review status.
- Env config points the app to the shared Postgres database and the shared Albert Pass WorkOS application.

## Non-goals
- No full HR platform.
- No employee surveillance.
- No AI job matching.
- No company-wide rollout.
- No company-wide dashboards or analytics.
- No gamification.
- No legal or HR compliance features.
- No social network or marketplace.
- No mobile app.
- No Cloudflare Pages, Workers/Functions, or D1.
- No per-app WorkOS application, client ID, or API key.
- No per-app database.
- No recurring billing plans.

## Monetization
- Buyer: a 34-year-old operations manager in his LinkedIn audience who knows their job is theater and wants an exit plan.
- Price: $99 one-time for the exit plan (proposal); $126/hr for a 1-hour review (proposal, based on his First Build rate).
- What paying adds beyond the free page: the written exit plan plus D'Vaughn's review of the worker's portfolio artifact.
- First paid test: one named worker from his LinkedIn career audience pays $99 for the exit plan within 7 days after the static prototype is shared.

## Distribution
- First channel: his LinkedIn audience, specifically the career audience.
- First named customer or community: mid-level operations managers in his LinkedIn career audience; first pilot customer: a 34-year-old operations manager from that audience.

## Success check
- Primary: one named worker buys the $99 exit plan (proposal) and produces one real deliverable they can show a manager or recruiter.
- Secondary usage counts only: audit completed in 10 minutes, at least one fake-work pattern named, user can explain the change to a manager or recruiter without sounding like a complaint.

## Preproduction branding: Rampwork
- App name: Rampwork.
- Logo/mark direction: a bold diagonal ramp with a stamped checkmark, drawn as a simple geometric mark.
- Color palette: Concrete #22262A, Signal Orange #FF6B35, Paper #F4F1EA, Slate #556066, Real Green #2E7D32.
- Typography pairing: Space Grotesk for headings, IBM Plex Mono for tables and data.
- Voice/tone: direct, practical, and anti-corporate; it talks like a manager who wants proof, not fluff.
- Theme config: primary Concrete, accent Signal Orange, surface Paper, success Real Green, muted Slate.
- Brand fit: industrial, practical, and proof-oriented for operations managers trying to escape theater.
