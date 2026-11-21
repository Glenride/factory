# PRD — #13 Exit ramp from fake email jobs

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the end of fake email jobs (half of corporate America knows their job is theater, build the exit ramp for people who want to do real work)"

PRD outline: Prototype #13 — Exit Ramp for Fake Email Jobs

Problem:
Many corporate jobs are theater: status updates, email chains, meetings, dashboards, approvals, and “visibility” work that create no real output. Workers know it, but they lack a safe way to identify fake work, reduce it, and move toward roles with tangible value.

User:
Mid-level knowledge workers in large organizations who suspect their job is mostly theater: managers, analysts, operations, HR, marketing, sales enablement, and project coordinators. They want to do real work, prove value, and transition to roles with measurable output.

Core loop:
1. Audit: user logs a week of tasks and marks each as real, theater, or unclear.
2. Exit plan: the tool identifies fake-work patterns and suggests one concrete replacement: a deliverable, skill, or role with measurable output.
3. Proof: user creates a small artifact — document, process, code, customer result, or portfolio piece — that demonstrates real work and can be shown to a manager, recruiter, or future employer.

What to build first:
Single HTML page with:
- 7-day task table
- dropdown for each task: real / theater / unclear
- simple “fake work score”
- “exit ramp” section: suggested real deliverable, skill to learn, role to target
- export button: copyable summary for manager, resume, or interview
- no login, no backend, no AI, no integrations

What NOT to build:
- full HR platform
- employee surveillance
- AI job matching
- company-wide rollout
- dashboards, analytics, gamification
- legal or HR compliance features
- social network or marketplace
- complex onboarding or account system

Success check:
- A user can complete the audit in 10 minutes.
- At least one fake-work pattern is clearly named.
- User produces one real deliverable or exit plan.
- User can explain the change to a manager or recruiter without sounding like a complaint.
- Prototype feels useful enough that a user would return after one week.
