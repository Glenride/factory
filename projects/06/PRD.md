# PRD — #06 Day-2 operations and upkeep

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for day 2, not day 0. Anyone can launch an app in a weekend now. But how can you keep it running, fix the mess, and grow it for 3 years."

Prototype #06: Build for Day 2

Problem:
Modern builders can launch an app in a weekend, but most die on day 2 because there is no simple way to notice breakage, collect feedback, prioritize fixes, and keep shipping small improvements. The gap is not launch; it is maintenance, reliability, and growth.

User:
Solo founder, indie hacker, or small team that has just shipped an MVP and needs a lightweight operating system for the next 3 years.

Core loop in 3 steps:
1. Capture: the founder manually enters issues, errors, and feedback into a local form; the page also contains hardcoded sample signals for a fictional app. No live collection.
2. Triage: each entry is classified by keyword map and ranked by the scoring table below.
3. Ship: the founder marks one item resolved, assigns an owner, and records the patch in localStorage.

What to build first:
A single static HTML page called Day 2 Dashboard. The factory builds ONE static HTML page: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

The page shows:
- app status: sample status only for fictional app “Glenride Notes”: status “up”, last deploy “2026-11-20”, error count “3”; manual status entry saved to localStorage. No live status.
- recent feedback: hardcoded sample feedback plus manual entries saved to localStorage; top 5 shown by triage score.
- task queue: bug, improvement, experiment; classified by keyword map and ranked by scoring table.
- metrics: hardcoded sample metrics for fictional app “Glenride Notes” plus a CSV-paste box that renders pasted rows as the metrics table. No live metrics.
- action buttons: mark resolved, assign owner, ship patch; buttons update localStorage fields only.

Explicit rules:
Hardcoded sample dataset:

| Issue | Type | Severity | Impact | Effort | Score | Status | Owner |
|---|---|---:|---:|---:|---:|---|---|
| Login button crashes on Safari | bug | 3 | 3 | 1 | 14 | open | Maya |
| Onboarding copy unclear | improvement | 2 | 2 | 1 | 9 | open | Maya |
| Test referral banner | experiment | 1 | 2 | 2 | 5 | open | Maya |
| Dashboard metrics missing | bug | 2 | 1 | 1 | 7 | open | Maya |
| Churn spike in week 2 | bug | 3 | 2 | 2 | 11 | open | Maya |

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
- Pasted rows render as the metrics table.
- No live data is fetched.

Manual log form:
- Fields: issue, severity, status, owner
- Saved to localStorage.
- No backend.

Sample metrics table:

| date | active_users | retention | conversion | churn |
|---|---:|---:|---:|---:|
| 2026-11-20 | 120 | 38% | 4% | 12% |
| 2026-11-21 | 132 | 41% | 5% | 10% |

What NOT to build:
- authentication
- billing
- full analytics platform
- mobile app
- AI assistant
- multi-user permissions
- complex backend
- integrations beyond simple CSV paste
- live telemetry, live status, live metrics, or anything requiring a server
- anything that requires a team to maintain before the product has users

Monetization:
- Buyer: Maya, a solo founder who just shipped a notes app MVP (proposal).
- Price: $49 one-time for the Day 2 Dashboard template (proposal); $374.50 for a one-week ops review (proposal).
- What paying adds beyond the free page: the downloadable template plus D'Vaughn's review of the founder's real issue queue and a prioritized fix list.
- First paid test: Maya buys the $49 template by Nov 28, 2026, or signs a pilot for the $374.50 one-week ops review by Nov 28, 2026.

Distribution: D'Vaughn's X/Threads via the bot only, then the Glenride audience; first named customer: Maya.

Success check:
One founder buys the $49 template or signs a pilot for the $374.50 one-week ops review, and can name the one fix they shipped from the queue. Secondary usage signals, not required: daily dashboard use, issue count, and shipped fixes.
