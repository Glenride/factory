# PRD — #37 Undo button for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the "undo" button for agents. Giving an AI access to your inbox, calendar, or bank account is still terrifying. Whoever makes it safe to let go of the wheel wins."

PRD outline: Prototype #37 — Undo button for agents

Problem: AI agents can act in real systems like inbox, calendar, and bank accounts, but users fear irreversible mistakes. Trust requires a visible, immediate way to reverse actions, not just explanations.

User: A cautious professional who wants AI assistance but needs control: someone who will let an agent draft emails, schedule meetings, or move money only if every action can be paused, reviewed, and undone.

Core loop in 3 steps:
1. Agent proposes or performs an action with a clear intent, target, and expected effect.
2. User sees an action timeline with status: proposed, executed, reversible, irreversible.
3. User clicks Undo; the system reverses reversible actions, blocks irreversible ones, and shows what changed.

What to build first: a single HTML page that simulates an agent acting on a mock inbox, calendar, and bank account. It shows an action log, an Undo button, and a confirmation panel. The page should demonstrate action preview, execution, undo, and failure to undo an irreversible action.

What NOT to build: real integrations, full auth, payment rails, multi-agent orchestration, complex permissions, audit dashboards, mobile app, or autonomous recovery. Do not build a general agent platform; build the trust mechanism.

Success check: A user can watch an agent take three actions, undo two reversible actions, and understand why one action cannot be undone. The page should make the risk visible and the control obvious within 60 seconds.
