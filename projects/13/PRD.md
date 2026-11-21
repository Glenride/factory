# PRD — #13 Exit ramp from fake email jobs

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the end of fake email jobs (half of corporate America knows their job is theater, build the exit ramp for people who want to do real work)"

PRD outline: Prototype #13 — Exit Ramp for Fake Email Jobs

Problem:
Many corporate jobs are theater: status updates, email chains, meetings, dashboards, approvals, and “visibility” work that create no real output. Workers know it, but they lack a safe way to identify fake work, reduce it, and move toward roles with tangible value.

User:
Concrete user: a 34-year-old operations manager in a 1,000-person company who spends 6 months sending status emails, attending alignment meetings, and updating dashboards. They have lost about 10 hours per week to theater and would pay $99 to produce a real portfolio artifact to move into a role with measurable output.

Mid-level knowledge workers in large organizations who suspect their job is mostly theater: managers, analysts, operations, HR, marketing, sales enablement, and project coordinators. They want to do real work, prove value, and transition to roles with measurable output.

Core loop:
1. Audit: user logs a week of tasks and marks each as real, theater, or unclear.
2. Exit plan: the page applies the hardcoded rules below to identify fake-work patterns and choose one concrete replacement: a deliverable, skill, or role with measurable output.
3. Proof: user creates a small artifact — document, process, code, customer result, or portfolio piece — that demonstrates real work and can be shown to a manager, recruiter, or future employer.

What to build first:
Single static HTML page with:

- 7-day task table
- dropdown for each task: real / theater / unclear
- fake-work score rule:

| Category | Score |
|---|---:|
| real | 0 |
| theater | 1 |
| unclear | 0.5 |

Fake-work score = sum of task scores / number of tasks × 100.

- theater pattern keyword map:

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

- exit ramp mapping table:

| Top theater pattern | Chosen real deliverable | Skill to learn | Role to target |
|---|---|---|---|
| status theater | one-page outcome brief showing business result | outcome writing | operations manager |
| meeting theater | 15-minute decision memo with owner and deadline | decision design | product manager |
| dashboard theater | customer problem map with one metric that changes behavior | metric design | analytics manager |
| email theater | single-threaded action tracker with owners and due dates | process design | operations manager |
| visibility theater | portfolio artifact: before/after case study | storytelling | product manager |
| approval theater | decision log with criteria and outcomes | governance | operations manager |

- hardcoded sample dataset written into the page:

| Day | Task | Category |
|---|---|---|
| 1 | Send weekly status update to leadership | theater |
| 2 | Attend alignment meeting | theater |
| 3 | Update dashboard metrics | theater |
| 4 | Email chain about ticket | theater |
| 5 | Review approval workflow | unclear |
| 6 | Build customer churn dashboard | real |
| 7 | Write customer problem map | real |

Sample output from the hardcoded dataset:

- Fake-work score: 45.7%
- Top 3 theater patterns: status theater, meeting theater, dashboard theater
- Chosen real deliverable: one-page outcome brief
- Skill to learn: outcome writing
- Role to target: operations manager

- export button: copyable one-page summary containing the fake-work score, the top 3 theater patterns, the chosen real deliverable, and the skill to learn
- browser localStorage stores the audit on one device
- no login, no backend, no AI, no integrations, no payment processing, no database, no live data, no multi-user collaboration, no mobile app

What NOT to build:
- full HR platform
- employee surveillance
- AI job matching
- company-wide rollout
- dashboards, analytics, gamification
- legal or HR compliance features
- social network or marketplace
- complex onboarding or account system
- payment processing inside the static page
- accounts, login, server, backend, database, live data, multi-user collaboration, mobile app

Monetization:
- Buyer: a 34-year-old operations manager in his LinkedIn audience who knows their job is theater and wants an exit plan.
- Price: $99 one-time for the exit plan (proposal); $126/hr for a 1-hour review (proposal, based on his First Build rate).
- What paying adds beyond the free page: the written exit plan plus D'Vaughn's review of the worker's portfolio artifact.
- First paid test: one named worker from his LinkedIn career audience pays $99 for the exit plan within 7 days after the static prototype is shared.

Distribution:
- First channel: his LinkedIn audience, specifically the career audience.
- First named customer or community: mid-level operations managers in his LinkedIn career audience; first pilot customer: a 34-year-old operations manager from that audience.

Success check:
- Primary: one named worker buys the $99 exit plan (proposal) and produces one real deliverable they can show a manager or recruiter.
- Secondary usage counts only: audit completed in 10 minutes, at least one fake-work pattern named, user can explain the change to a manager or recruiter without sounding like a complaint.
