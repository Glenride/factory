# PRD — #06 Day-2 operations and upkeep

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for day 2, not day 0. Anyone can launch an app in a weekend now. But how can you keep it running, fix the mess, and grow it for 3 years."

Prototype #06: Build for Day 2

Problem:
Modern builders can launch an app in a weekend, but most die on day 2 because there is no simple way to notice breakage, collect feedback, prioritize fixes, and keep shipping small improvements. The gap is not launch; it is maintenance, reliability, and growth.

User:
Solo founder, indie hacker, or small team that has just shipped an MVP and needs a lightweight operating system for the next 3 years.

Core loop in 3 steps:
1. Capture: collect usage signals, errors, and user feedback in one place.
2. Triage: turn signals into a ranked queue of fixes, improvements, and experiments.
3. Ship: make one small change, measure impact, and repeat.

What to build first:
A single HTML page called Day 2 Dashboard. It shows:
- app status: up/down, last deploy, error count
- recent feedback: top 5 issues from users
- task queue: bug, improvement, experiment
- metrics: active users, retention, conversion, churn
- action buttons: mark resolved, assign owner, ship patch

What NOT to build:
- authentication
- billing
- full analytics platform
- mobile app
- AI assistant
- multi-user permissions
- complex backend
- integrations beyond simple CSV or webhook
- anything that requires a team to maintain before the product has users

Success check:
After 7 days, the prototype is successful if:
- at least one real issue is detected and fixed
- at least one improvement is shipped
- usage or retention does not decline
- the owner can explain what changed and why
- the dashboard is used daily without extra tooling
