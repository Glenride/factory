# PRD — #15 Proactive background AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for life after the chat box. Typing prompts already feels old. The best AI products won't look like chatbots at all, they'll just sit in the background and proactively handle things."

Problem: Chat boxes make users do the work: they must notice a need, type a prompt, provide context, and wait. The prototype is a static storyboard mock that shows what an ambient assistant could look like. It does not observe real context, connect to real tools, or prove proactive intelligence.

User: Priya, 34, operations manager at a 12-person agency. She is drowning in calendar, inbox, tasks, and recurring workflows. She loses 2–3 hours per week chasing replies, meeting prep, and overdue invoices. She would pay $20/mo if an assistant could surface the next action without her typing a prompt.

Monetization:
- Buyer: Priya, operations manager at a 12-person agency, drowning in inbox and calendar.
- Price: $20/mo (proposal, unverified).
- What paying adds beyond the free page: real calendar/inbox connections, real task status, and actions that actually execute: draft reply, schedule reminder, flag invoice.
- First paid test: Priya signs a paid pilot for $20/mo for the real ambient assistant by Dec 1, 2026.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named customer: Priya, operations manager at a 12-person agency.

Core loop:
1. Hardcoded sample dataset written into the page:
   - Meetings: 3 — “Client kickoff 10:00,” “Budget review 14:00,” “Vendor call 16:00”
   - Unread emails: 4 — Sarah reply needed, invoice overdue, boss deadline, newsletter
   - Open tasks: 2 — “Prepare Q2 report,” “Renew domain”
   - Deadlines: “Invoice due today,” “Q2 report due Friday”

2. Explicit rule map:
   | Signal | Score | Suggestion | Status after Accept |
   |---|---:|---|---|
   | Invoice overdue | 3 | Flag overdue invoice | Waiting for approval |
   | Meeting within 2 hours | 2 | Prepare meeting brief | Draft ready |
   | Reply requested | 1 | Draft reply to Sarah | Draft ready |
   | Newsletter | 0 | Ignore | No action |

3. Keyword map:
   - “kickoff” or “review” + meeting within 2 hours → “Prepare meeting brief”
   - sender contains “Sarah” + subject contains “reply” → “Draft reply to Sarah”
   - subject contains “invoice” or task status contains “overdue” → “Flag overdue invoice”

4. UI action: Accept, Edit, or Ignore updates the status line on the page only. The last status is stored in browser localStorage on one device. No backend, no live data, no integrations.

What to build first:
A storyboard mock with sample data. Today's context (3 meetings, 4 unread emails, 2 open tasks) is hardcoded. Three suggestions are hardcoded. Accept/Edit/Ignore updates the status line on the page only. Nothing is connected to anything.

This prototype tests the interaction, not the intelligence. It cannot prove proactivity.

This is a demo/lead magnet, not a standalone business, until the real integrations exist.

What NOT to build:
- Chat interface.
- Prompt input.
- Real integrations.
- Autonomous irreversible actions.
- Complex auth.
- Multi-agent orchestration.
- Long reasoning traces.
- Settings or dashboards beyond the core loop.
- Server, backend, accounts/login, payments, chatbot, database, live data, multi-user, mobile app.
- Browser localStorage is the only persistence.

Success check: Priya signs a paid pilot for $20/mo for the real ambient assistant and accepts one suggestion in the static mock; usage counts are secondary.
