# PRD — #36 Second act after 65

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for people who can't retire at 65. Either they can't afford it or they're going to live to 95 and don't want to spend 30 years watching TV. The second act market is huge."

PRD: Prototype #36: Second Act Planner

Problem:
Retirement at 65 is broken for many people. Some cannot afford it. Others expect to live to 95 and do not want 30 years of passive waiting. They need a practical way to design a second act: income, purpose, health, and contribution after 65.

User:
Adults 45-70 who are not financially ready for traditional retirement, or who want to keep working, learning, or contributing into their 80s and 90s. They are anxious about money, identity, and longevity. Named example: Marta, 58, freelance operations manager, $30k savings, 10 years before planned retirement, wants a second-act income plan.

Distribution:
First channel: D'Vaughn's LinkedIn and X/Threads posts. First named customer/community: Marta, 58, freelance operations manager, and the "Second Act After 65" LinkedIn pilot group.

Monetization:
- Buyer: Marta, 58, freelance operations manager, $30k savings, 10 years before planned retirement, wants a second-act income plan.
- Price: $99 one-time for the full plan plus 30-day checklist (proposal); $29/mo for a monthly check-in (proposal).
- What paying adds beyond the free page: the full personalized plan with income math, path scoring details, and a human review of the buyer's first income experiment; the free static page only shows a sample plan and checklist.
- First paid test: Marta pays $99 for the full plan and 30-day checklist within 7 days of the static page launch.

Caution: No investment advice, no legal or medical advice. Every income figure is labelled an estimate.

Core loop:
1. Assess: user answers 10 questions about age, health, savings, skills, desired work, and retirement date.
2. Plan: The page applies a hardcoded plan-generation rule: the 10 questions, scoring table, keyword map, and rough income formula below determine one of 3 paths: part-time work, micro-business, or community role.
3. Act: user picks one path and gets a 30-day starter checklist: one skill to learn, one income experiment, one social connection, one health habit.

Plan-generation rule:

10 questions:
1. Age: 45-70.
2. Savings band: <$10k, $10k-$50k, >$50k.
3. Health band: 1-10.
4. Skill keyword: operations, consulting, digital, trades, teaching, caregiving, community, volunteering, none.
5. Desired work keyword: consulting, part-time, micro-business, digital, trades, caregiving, community, volunteering, travel, learning.
6. Retirement date: 65, 70, 75, 95.
7. Available hours per week: 0-5, 6-10, 11-20, 21+.
8. Income need: $0/mo, $500/mo, $1000/mo, $2000/mo.
9. Social connection need: low, medium, high.
10. Risk tolerance: low, medium, high.

Scoring table:

| Condition | Path rule |
|---|---|
| Health <= 4 or available hours <= 5 | Path C: Community role |
| Savings > $50k, risk tolerance medium/high, skill keyword in operations/consulting/digital/trades, available hours >= 11 | Path B: Micro-business |
| Savings $10k-$50k, skill keyword in operations/consulting/digital/trades/teaching, available hours >= 6 | Path A: Part-time work |
| Savings <$10k, skill keyword in caregiving/community/volunteering, or social connection need high | Path C: Community role |
| Otherwise | Path A: Part-time work if skill keyword is operations/consulting/digital/trades/teaching; otherwise Path C: Community role |

Keyword map:

| Keyword | Path |
|---|---|
| operations, consulting, digital, trades, teaching | Part-time work |
| operations, consulting, digital, trades | Micro-business if savings > $50k, risk medium/high, hours >= 11 |
| caregiving, community, volunteering, travel, learning | Community role |
| part-time, consulting, freelance | Part-time work |
| micro-business, digital, trades | Micro-business if conditions above are met |

Rough income formula:

| Path | Formula | Example estimate |
|---|---|---|
| Part-time work | hours × hourly rate | 12 hrs × $75/hr = $900/mo (estimate) |
| Micro-business | hours × hourly rate × 0.7 | 12 hrs × $75/hr × 0.7 = $630/mo (estimate) |
| Community role | stipend + hours × hourly rate × 0.2 | $200 stipend + 10 hrs × $25/hr × 0.2 = $250/mo (estimate) |

Hardcoded sample dataset:

| Name | Age | Savings | Health | Skill | Desired work | Retirement date | Hours | Risk | Path | Rough income |
|---|---:|---:|---:|---|---|---:|---:|---|---|---|
| Marta | 58 | $30k | 7 | operations | consulting | 70 | 12 | medium | Part-time work | 12 × $75 = $900/mo (estimate) |
| Ray | 62 | $60k | 8 | digital | micro-business | 75 | 15 | high | Micro-business | 15 × $60 × 0.7 = $630/mo (estimate) |
| Linda | 67 | $8k | 4 | caregiving | community | 95 | 5 | low | Community role | $200 + 5 × $25 × 0.2 = $250/mo (estimate) |

What to build first:
Single HTML page with:
- headline: “Design your second act”
- short questionnaire
- explicit scoring table and keyword map
- plan card produced by the hardcoded rule above
- 30-day checklist
- optional localStorage save of answers and selected path; no email capture, no backend, no accounts, no payments, no live data, no multi-user, no mobile app

What NOT to build:
- full financial modeling
- investment advice
- complex user accounts
- mobile app
- AI chatbot
- marketplace
- legal or medical advice
- long onboarding
- server, backend, accounts/login, payments, chatbot, database, live data, multi-user, or any feature requiring those
- email capture; use localStorage only

Success check:
- One named buyer pays $99, picks a path, and completes the first checklist item within 7 days.
- Secondary: questionnaire completions, path selections, and checklist saves in localStorage.
