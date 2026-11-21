# PRD — #41 Helping people actually own assets

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for people who don't own anything anymore. You rent your apartment, lease your car, stream your music, and subscribe to your software. Anything that helps regular people actually own an asset again wins"

PRD outline: prototype #41

Problem:
Regular people increasingly live in subscription and rental systems. They pay for housing, transport, software, media, and services, but rarely build ownership. This creates financial fragility: no equity, no resale value, no control, and no long-term asset base.

User:
Marcus, 34, a renter/gig worker paying $1,200/month rent, $450/month car lease, $30/month software subscription, and $15/month streaming. He wants to convert at least one recurring expense into an owned asset within 12 months without needing wealth, technical skill, or a large upfront investment.

Core loop in 3 steps:
1. Identify a recurring expense the user already pays, such as rent, car lease, software subscription, streaming, or equipment rental, using the keyword map below.
2. Show a simple ownership path using the hardcoded equity formula below.
3. Track progress toward ownership with the ownership-score rule below and the next action from the keyword map below.

Explicit rules and sample data, no magic:
- The factory builds ONE static HTML page: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.
- This page is a calculator and a lead magnet. It does not execute any purchase, contract, or transfer.
- Asset keyword map:

| Expense keyword | equity_share |
|---|---:|
| rent, apartment, lease | 10% |
| car, vehicle, lease | 15% |
| software, subscription, SaaS | 20% |
| streaming, media, music | 5% |
| equipment, tool, rental | 25% |
| default | 10% |

- Equity formula:
  `estimated_equity_after_12_months = monthly_cost × 12 × equity_share`
  This is labelled as an estimate, not a guarantee.

- Ownership-score rule:
  `ownership_score = min(100, months_of_ownership × 5 + converted_equity_share × 100)`
  For the initial 12-month estimate, `months_of_ownership = 12` and `converted_equity_share = equity_share`.

- Progress bar rule:
  `progress_bar_width = ownership_score%`

- Next-action keyword map:

| Expense keyword | next action |
|---|---|
| rent, apartment, lease | Ask landlord about rent-to-own, shared equity, or lease-to-buy options. |
| car, vehicle, lease | Ask dealer about lease-to-buy, buyout, or resale options. |
| software, subscription, SaaS | Switch to a one-time license, open-source alternative, or owned tool. |
| streaming, media, music | Buy one owned media item, library card, or physical copy. |
| equipment, tool, rental | Buy used equipment or join a tool-sharing group. |
| default | Identify one recurring expense and ask for a buyout, resale, or shared-ownership option. |

- Hardcoded sample dataset written into the page:

| expense | monthly cost | keyword | equity_share | estimated equity after 12 months | ownership score | next action |
|---|---:|---|---:|---:|---:|---|
| Rent | $1,200 | rent | 10% | $1,440 | 70 | Ask landlord about rent-to-own, shared equity, or lease-to-buy options. |
| Car lease | $450 | car | 15% | $810 | 75 | Ask dealer about lease-to-buy, buyout, or resale options. |
| Software subscription | $30 | software | 20% | $720 | 80 | Switch to a one-time license, open-source alternative, or owned tool. |
| Streaming | $15 | streaming | 5% | $90 | 65 | Buy one owned media item, library card, or physical copy. |
| Equipment rental | $120 | equipment | 25% | $360 | 85 | Buy used equipment or join a tool-sharing group. |

What to build first:
A single static HTML page that lets a user enter one recurring expense and see a simple ownership conversion plan. The page should include:
- expense type
- monthly cost
- ownership goal
- estimated equity after 12 months
- one next action
- a simple visual progress bar
- a “start owning” button that saves the plan locally in browser localStorage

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
- server
- backend
- accounts/login
- payments
- chatbot
- database
- live data
- multi-user
- mobile app

Browser localStorage is the only persistence.

Monetization
- Buyer: Marcus, a 34-year-old renter/gig worker paying $1,200/month rent and $450/month car lease.
- Price: $29 one-time ownership plan, labelled as a proposal and unverified.
- What paying adds beyond the free page: a full ownership plan with the next action, a paperwork checklist, and a monthly progress review template.
- First paid test: Marcus signs a pilot and pays $29 for the ownership plan by Dec 15, 2026.

Distribution: First channel: his X/Threads via the bot only. First named customer/community: Den pilot group, starting with Marcus.

Success check:
One named buyer, Marcus, signs a pilot and pays $29 for the ownership plan, then takes the first action within 30 days. Secondary: at least 10 visitors complete the calculator and save a plan in localStorage.
