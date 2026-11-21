# PRD — #12 Spend controls for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for agents that need to spend money (they're getting virtual cards and budgets, someone builds the spend controls, fraud protection, receipts)"

PRD outline — Prototype #12: Agent Spend Control

Problem: AI agents are being given virtual cards and budgets, but they need safe spend controls, fraud protection, and receipts. Without guardrails, agents can overspend, make risky purchases, or leave no audit trail.

User: Agent operators, platform teams, finance admins, and developers deploying autonomous agents that can make purchases.

Core loop in 3 steps:
1. Agent submits a spend request: amount, merchant, purpose, card, and context.
2. Spend control checks budget, policy, risk score, and fraud signals, then approves, denies, or limits the spend.
3. Approved spend executes, a receipt is captured, the budget updates, and anomalies are flagged for review.

What to build first: a single HTML page that simulates the control layer. Include:
- Virtual card status and remaining budget
- Spend request form
- Simple policy rules: max amount, allowed merchant categories, daily limit
- Approve/deny/limit buttons
- Receipt view
- Fraud flag panel
- Transaction history

What NOT to build:
- Real card issuing
- Real payment processing
- Full fraud detection engine
- Multi-agent coordination
- Authentication and user accounts
- Billing or enterprise dashboards
- Mobile app
- Deep integrations with banks or merchants

Success check: A user can simulate three spend requests:
- One within budget and approved
- One over budget and denied
- One suspicious merchant and flagged

After each request, the page shows the decision, updated budget, receipt, and risk status. The prototype proves the spend-control loop without moving real money.
