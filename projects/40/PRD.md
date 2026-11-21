# PRD — #40 Keeping marriages alive

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for keeping marriages alive. Couples are stretched thin with work, kids, and money, and traditional therapy is $250 an hour with a waitlist. Anything that actually saves relationships is priceless."

Problem:
Marriages are under pressure from time, money, parenting, work, and unresolved conflict. Couples want help, but therapy is expensive, slow, and hard to access. Many relationships fail because small issues are not addressed early.

User:
Specific user: Maya, 34, nurse, married, two kids, working 12-hour shifts. Jordan, 36, logistics manager, married, two kids, working evenings. They are stretched thin, cannot wait for $250/hr therapy, and need a low-cost way to notice tension before it becomes a fight.

Core loop in 3 steps:
1. Each partner enters a short daily check-in: mood, stress level, relationship concern, and one thing they need from the other.
2. The page applies hardcoded pattern rules and fills one suggested action: a conversation prompt, a boundary, a gratitude practice, or a conflict-resolution step.
3. The couple completes the action, reflects on what changed, and the page fills a weekly summary template showing progress, risk areas, and next steps.

What to build first:
A single static HTML page prototype with two profiles on one device, Partner A and Partner B, no accounts, no sign-in, no server, no backend, no payments, no chatbot, no database, no live data, no multi-user sync, and no mobile app. Browser localStorage is the only persistence. A “copy summary” button produces a plain-text weekly summary.

Include a “conflict mode” where both partners describe a recent issue and the page fills a template summary from both partners’ answers: what happened, what each one needs, and one next step.

Pattern rule, hardcoded in the page:

| Condition | Rule | Suggested action |
|---|---|---|
| Partner A stress is 4 or 5 for 3 consecutive days | Suggest conversation prompt: “What would make this week easier?” | Conversation prompt |
| Partner B stress is 4 or 5 for 3 consecutive days | Suggest boundary: “Protect 15 minutes before bedtime for the couple.” | Boundary |
| Both partners’ mood is 1 or 2 for 2 consecutive days | Suggest gratitude practice: each writes one thing they appreciated about the other. | Gratitude practice |
| Conflict text contains any keyword: never, always, blame, ignored, unfair, shut out, resent | Fill conflict template: “What happened,” “What each one needs,” “One next step.” | Conflict template |
| Both partners’ “need” field contains “help” or “time” | Suggest 10-minute check-in: one partner speaks, the other listens without solving. | Check-in |

Relationship score rule, hardcoded in the page:

| Score component | Calculation |
|---|---|
| Stress score | 100 minus average stress × 8 |
| Mood score | 100 minus mood deficit × 4, where mood deficit is 5 minus average mood |
| Conflict keyword score | 100 minus conflict keyword hits × 5 |
| Final relationship score | Average of stress score, mood score, and conflict keyword score |

Keyword map, hardcoded in the page:

| Keyword | Meaning for the page |
|---|---|
| never | High conflict risk |
| always | High conflict risk |
| blame | High conflict risk |
| ignored | Connection risk |
| unfair | Boundary risk |
| shut out | Communication risk |
| resent | Escalation risk |

Hardcoded sample dataset written into the page:

| Day | Partner A mood | Partner A stress | Partner A concern | Partner A need | Partner B mood | Partner B stress | Partner B concern | Partner B need | Conflict text |
|---|---:|---:|---|---|---:|---:|---|---|---|
| 1 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | You never help with the kids. |
| 2 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | I feel ignored when you work late. |
| 3 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | It is unfair that I handle everything. |

What NOT to build:
Do not build full therapy, video calls, therapist matching, billing, payment UI, mobile app, AI personality, gamification, long-term analytics, peer benchmarks, live data, sharing links, multi-device sync, monitoring, sending, sign-in, or “learns your preferences.” Do not diagnose mental health issues. Do not create a complex onboarding flow. Do not make it feel like a clinical product.

Caution: No therapy, no diagnosis, no clinical claims. This is a check-in tool, not a therapist.

Monetization
- Buyer: Maya and Jordan, a named Den pilot couple, both working parents, unable to wait for or afford $250/hr therapy.
- Price: $15/mo, proposal, unverified.
- What paying adds beyond the free page: guided weekly check-ins and a monthly human-reviewed plain-text summary, handled outside the static page.
- First paid test: Maya and Jordan pay $15/mo by Dec 1, 2026 for a 4-week manual pilot using the static page plus email summaries.

Distribution
First channel: his X/Threads via the bot only. First named customer or community: Den pilot couple Maya and Jordan.

Success check:
One named couple, Maya and Jordan, signs a $15/mo pilot and completes one suggested action that reduces tension. Secondary usage counts: they use the page for 3 days and copy the weekly summary.
