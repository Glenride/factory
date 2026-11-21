# PRD — #12 Spend controls for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for agents that need to spend money (they're getting virtual cards and budgets, someone builds the spend controls, fraud protection, receipts)"

PRD outline — Prototype #12: Agent Spend Control

Problem: AI agents are being given virtual cards and budgets, but they need safe spend controls, fraud protection, and receipts. Without guardrails, agents can overspend, make risky purchases, or leave no audit trail.

User: Agent operators, platform teams, finance admins, and developers deploying autonomous agents that can make purchases.

Monetization:
- Buyer: Techne agent platform team, specifically a platform team or finance admin running agents with virtual cards.
- Price: $99/mo per team for up to $10,000/mo in agent spend; $299/mo for up to $50,000/mo; $499/mo above $50,000/mo. Proposal, unverified.
- What paying adds beyond the free page: real card controls via a card-issuing partner, real fraud flags, real receipts, and audit export.
- First paid test: Techne agent platform team signs a $99/mo 30-day pilot for the spend-control prototype by Dec 31, 2026.

Distribution: First channel: Gitcoin/Techne agent-builder community he already talks to. First named customer/community: Techne agent platform team / Gitcoin/Techne agent operators.

Core loop in 3 steps:
1. Agent submits a spend request: amount, merchant, purpose, card, and context.
2. The page applies hardcoded spend-control rules:
   - Scoring table:
     | Condition | Score |
     |---|---:|
     | amount > remaining budget | +100 |
     | amount > daily limit ($200) | +60 |
     | merchant category in denied list | +80 |
     | merchant name contains fraud keyword | +40 |
     | amount > 50% of remaining budget | +20 |
     | merchant category in allowed list and amount <= remaining budget | 0 |
   - Keyword map:
     - Fraud keywords: gift, crypto, casino, lottery, wire, cash, prepaid, offshore, unknown, adult, gambling.
     - Allowed merchant categories: software, cloud, office supplies, travel, hardware.
     - Denied merchant categories: gambling, crypto, gift cards, wire transfer, cash, prepaid cards, adult.
   - Decision rule:
     - If amount > remaining budget: deny.
     - If score >= 80: deny and flag.
     - If score >= 40: limit to min(remaining budget, daily limit, max amount $100).
     - If score < 40: approve.
3. Approved or limited spend is simulated, a receipt is shown, remaining budget updates in browser localStorage, and flagged requests appear in the fraud flag panel.

What to build first: a single HTML page that simulates the control layer. Include:
- Virtual card status and remaining budget: hardcoded sample card: card ID `AGENT-001`, monthly budget $500, remaining $500.
- Spend request form: amount, merchant, purpose, card, context.
- Simple policy rules hardcoded in the page: max amount $100, allowed merchant categories: software, cloud, office supplies, travel, hardware; denied merchant categories: gambling, crypto, gift cards, wire transfer, cash, prepaid cards, adult; daily limit $200.
- Approve/deny/limit buttons.
- Receipt view.
- Fraud flag panel.
- Transaction history.
- Hardcoded sample dataset:
  1. `GitHub Copilot`, category `software`, amount $50, purpose `agent tooling`, score 0, decision approve, receipt shown, remaining budget $450.
  2. `AWS`, category `cloud`, amount $250, purpose `agent compute`, score 60, decision limit to $100, receipt shown, remaining budget $400.
  3. `GiftCardShop`, category `gift cards`, amount $100, purpose `misc`, score 120, decision deny and flag, fraud keyword hit: `gift`, remaining budget unchanged.
- Persistence: browser localStorage only. No server, backend, accounts/login, payments, chatbot, database, live data, multi-user, or mobile app.

What NOT to build:
- Real card issuing
- Real payment processing
- Full fraud detection engine
- Multi-agent coordination
- Authentication and user accounts
- Billing or enterprise dashboards
- Mobile app
- Deep integrations with banks or merchants
- Server-side data storage
- Live merchant or bank data
- Multi-user collaboration
- Chatbot
- Database
- Mobile app

Success check: Techne agent platform team signs a paid pilot for $99/mo by Dec 31, 2026. Secondary usage check: a user can simulate three spend requests:
- One within budget and approved
- One over budget and denied
- One suspicious merchant and flagged

After each request, the page shows the decision, updated budget, receipt, and risk status. The prototype proves the spend-control loop without moving real money.
