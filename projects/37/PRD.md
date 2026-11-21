# PRD — #37 Undo button for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the "undo" button for agents. Giving an AI access to your inbox, calendar, or bank account is still terrifying. Whoever makes it safe to let go of the wheel wins."

PRD outline: Prototype #37 — Undo button for agents

Problem: AI agents can act in real systems like inbox, calendar, and bank accounts, but users fear irreversible mistakes. Trust requires a visible, immediate way to reverse actions, not just explanations.

User: A cautious professional who wants AI assistance but needs control: someone who will let an agent draft emails, schedule meetings, or move money only if every action can be paused, reviewed, and undone.

Core loop in 3 steps:
1. The page shows an agent action with a clear intent, target, and expected effect.
2. The page displays an action timeline with status: proposed, executed, reversible, irreversible.
3. The user clicks Undo; the page applies the hardcoded undo rule below: reversible actions are marked undone and their sample effect is removed; irreversible actions are marked blocked and show why.

Hardcoded undo rule (no magic):

| Action | Intent | Target | Expected effect | Status | Reversible? | Undo behavior |
|---|---|---|---|---|---|---|
| Draft email reply | Reply to customer | customer@example.com | Send email | executed | Yes | Undo removes the sent email from the mock inbox and marks the action undone |
| Schedule meeting | Add team sync | Team calendar | Add event | executed | Yes | Undo removes the event from the mock calendar and marks the action undone |
| Move money | Pay vendor | $500 transfer | Transfer funds | executed | No | Undo is blocked; the page shows “irreversible: transfer already executed” |

Status keyword map:
- proposed = no effect applied yet
- executed = effect applied in the hardcoded sample state
- reversible = Undo button enabled
- irreversible = Undo button disabled

What to build first: a single static HTML page that simulates an agent acting on a mock inbox, calendar, and bank account. It shows an action log, an Undo button, and a confirmation panel. The page demonstrates action preview, execution, undo, and failure to undo an irreversible action. Browser localStorage is the only persistence; all inbox, calendar, and bank state is hardcoded sample data written into the page. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app.

What NOT to build: real integrations, full auth, payment rails, multi-agent orchestration, complex permissions, audit dashboards in the prototype, mobile app, or autonomous recovery. Do not build a general agent platform; build the trust mechanism.

Monetization:
- Buyer: AcmeOps platform team building agent workflows for cautious professionals.
- Price: $99/mo per team (proposal).
- What paying adds beyond the free page: a paid proposal for a real undo layer on their real inbox/calendar/bank with a full audit trail; the static prototype only demonstrates the rule with hardcoded samples.
- First paid test: AcmeOps pays $99/mo proposal for a 30-day paid pilot of the undo audit trail by Dec 15, 2026.

Distribution: First channel: the agent-builder community he already talks to; first named customer/community: AcmeOps platform team.

Success check: A user can watch an agent take three actions, undo two reversible actions, and understand why one action cannot be undone. The page should make the risk visible and the control obvious within 60 seconds. Primary success: AcmeOps signs a paid pilot for $99/mo proposal by Dec 15, 2026. Secondary usage: 10 local demo completions.
