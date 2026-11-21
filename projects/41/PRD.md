# PRD — #41 Helping people actually own assets

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for people who don't own anything anymore. You rent your apartment, lease your car, stream your music, and subscribe to your software. Anything that helps regular people actually own an asset again wins"

PRD outline: prototype #41

Problem:
Regular people increasingly live in subscription and rental systems. They pay for housing, transport, software, media, and services, but rarely build ownership. This creates financial fragility: no equity, no resale value, no control, and no long-term asset base.

User:
Everyday renters, subscribers, and gig workers who want to convert recurring payments into ownership without needing wealth, technical skill, or a large upfront investment.

Core loop in 3 steps:
1. Identify a recurring expense the user already pays, such as rent, car lease, software subscription, streaming, or equipment rental.
2. Show a simple ownership path: convert part of that payment into equity, shared ownership, resale value, or a transferable asset.
3. Track progress toward ownership with a visible “ownership score” and next action.

What to build first:
A single HTML page that lets a user enter one recurring expense and see a simple ownership conversion plan. The page should include:
- expense type
- monthly cost
- ownership goal
- estimated equity after 12 months
- one next action
- a simple visual progress bar
- a “start owning” button that saves the plan locally

The page should feel like a practical calculator, not a marketplace or investment platform.

What NOT to build:
- real financial transactions
- legal contracts
- brokerage integration
- credit scoring
- complex asset valuation
- multi-user accounts
- mobile app
- backend database
- AI recommendations
- payment processing
- regulatory compliance features

Success check:
A user can enter one real recurring expense, see a believable ownership path, and understand one concrete action they could take within 30 days. If the page makes ownership feel possible rather than abstract, the prototype works.
