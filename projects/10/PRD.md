# PRD — #10 Rooms that push back on your ideas

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for people who miss being told they're wrong. AI agrees with everything you say now. Real rooms where smart people actually push back on your ideas are becoming a luxury."

PRD outline: Prototype #10 — Disagreement Room

Problem: AI increasingly agrees with users, and real rooms where smart people push back are becoming rare. People miss being told they are wrong, especially when making decisions, building ideas, or testing plans. This prototype is a static disagreement room, not a reasoning engine. The prototype shows template critique, not real reasoning.

User: Alex, a 34-year-old solo founder who just launched a product and is about to lose $5,000 on a pricing decision. He wants honest critique before spending money. Secondary users: founders, writers, researchers, and managers with a decision to make.

Core loop in 3 steps:
1. User enters an idea, claim, plan, or draft with context fields: goal, audience, constraints, and confidence level from 1 to 10.
2. The page shows 3 persona templates, Skeptic, Operator, and Contrarian, each with hardcoded objection/question/test cards keyed to the idea’s topic. The topic is selected from a dropdown: pricing, hiring, product, or strategy. The page selects the topic using the hardcoded keyword map below, and the user can override it.
3. User revises the idea or accepts a verdict. The page ends with a summary: what is weak, what still stands, and what to test next, using the hardcoded verdict scoring table below.

Hardcoded rules for the prototype:

### Topic keyword map
| Keyword in idea | Topic selected |
|---|---|
| price, pricing, revenue, margin, discount | pricing |
| hire, recruit, team, staffing, talent | hiring |
| feature, product, MVP, launch, roadmap | product |
| strategy, positioning, growth, plan, direction | strategy |
| no keyword match | strategy |

### Persona critique dataset
| Topic | Persona | Objection | Question | Test |
|---|---|---|---|---|
| pricing | Skeptic | The price may be too high for the first customer segment. | What is the cheapest version that still proves value? | Offer a limited pricing test to 10 prospects. |
| pricing | Operator | Pricing changes create support and billing friction. | Who updates the price, and how is it communicated? | Run one manual pricing experiment before changing the product. |
| pricing | Contrarian | The price may be too low to signal seriousness. | Would a higher price change buyer behavior? | Test a premium version against the current version. |
| hiring | Skeptic | The role may not be necessary yet. | Can the task be done by an existing person or a contractor? | Try the role as a 2-week contract before hiring. |
| hiring | Operator | Hiring adds onboarding, management, and cost. | Who owns the role after hire? | Define one measurable output for the first 30 days. |
| hiring | Contrarian | The hire may solve a symptom, not the real bottleneck. | What problem would disappear if this role did not exist? | Map the workflow before hiring. |
| product | Skeptic | The feature may not be the thing customers actually want. | What evidence proves customers care? | Interview 5 customers before building. |
| product | Operator | The feature may create maintenance and support load. | Who maintains it after launch? | Build the smallest version that can be supported. |
| product | Contrarian | The product may be too broad for the first user. | What is the narrowest use case that still matters? | Test one core use case only. |
| strategy | Skeptic | The plan may depend on assumptions that are not tested. | What must be true for this plan to work? | Identify the riskiest assumption and test it first. |
| strategy | Operator | The plan may lack execution capacity. | Who does the work, and when? | Break the plan into one 2-week milestone. |
| strategy | Contrarian | The strategy may be optimizing for the wrong outcome. | What would success look like if the current goal is wrong? | Define an alternative success metric. |

### Verdict scoring table
| Condition | Verdict |
|---|---|
| Confidence 1–3, or goal is empty | Weak |
| Confidence 4–6, and at least one context field is filled | Mixed |
| Confidence 7–10, and goal, audience, and constraints are filled | Strong |

What to build first: Single HTML page with:
- Idea input box
- Context fields: goal, audience, constraints, confidence
- Topic dropdown: pricing, hiring, product, strategy
- “Challenge me” button
- Output panel with 3 personas
- Each persona shows: objection, question, suggested test from the hardcoded dataset
- Verdict from the hardcoded scoring table
- “Revise” button saves the current idea and context in browser localStorage and re-runs the same hardcoded topic map and verdict rule
- No share link
- Browser localStorage is the only persistence

What NOT to build: accounts, chat history, multiplayer rooms, voice, mobile app, complex persona systems, moderation tools, dashboards, integrations, paid plans, real-time video, social feeds, share link, payments, backend, database, live data, multi-user, server, login, chatbot, or anything requiring a second person to operate the page.

## Monetization
Buyer: Alex, a 34-year-old solo founder with a pricing decision.  
Price: $25 per expert-reviewed critique session, proposal; $49/mo for one room a week, proposal.  
What paying adds beyond the free page: D’Vaughn writes a human expert critique instead of the hardcoded template cards.  
First paid test: Alex pays $25 for one expert-reviewed critique session by December 21, 2026.

## Distribution
First channel: D’Vaughn’s Den; first named customer/community: Alex, a solo founder in the Den with a pricing decision.

Success check: Alex pays $25 for one expert-reviewed critique session and revises the idea based on one objection. Secondary: localStorage records at least one revision on the tester’s device.

Note: Overlap with #30: #10 is the buyer-facing critique room; #30 is the operator workflow that produces a signed-off deliverable.
