# PRD — #19 A human on the hook

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for someone taking the blame. AI can write the contract or read the scan, but a machine can't look you in the eye when it goes wrong. People still pay for a human on the hook."

PRD outline — Prototype #19: Human on the hook

Problem: AI can draft contracts, read scans, summarize risks, and produce deliverables, but when something goes wrong, no machine can take responsibility. People pay for a named human who can be blamed, questioned, and held accountable.

User: Buyers of AI-assisted work where trust matters: legal drafts, medical scans, financial advice, vendor contracts, project plans, compliance reviews. They want speed from AI but accountability from a person.

Core loop in 3 steps:
1. User submits a task with risk level: “AI draft only,” “human review,” or “human accountable.”
2. AI produces the deliverable; a human reviews, edits, signs, and accepts responsibility.
3. If the output fails, the human owns the incident: acknowledges the problem, explains what happened, and provides a fix.

What to build first: single HTML page with:
- Intake form: task, deadline, risk level, contact info.
- AI draft preview.
- “Accountable human” panel: name, role, review status, liability statement.
- “This went wrong” button that opens a human response form.
- Trust badge: “A human is on the hook.”

What NOT to build:
- Real legal or medical liability.
- Payment system.
- AI model training.
- Full CRM.
- Identity verification.
- Multi-user dashboards.
- Automated escalation.
- Claims processing.
- Deep compliance workflows.

Success check: A user submits a risky task, sees the AI draft, chooses the human-accountable version, and when a failure scenario appears, contacts the named human instead of the AI. If the user says, “I want someone to answer when it breaks,” the prototype has value.
