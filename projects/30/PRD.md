# PRD — #30 90% automated, 10% human sign-off

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the 90% automated, 10% human sign-off model (clients don't actually care if AI did the heavy lifting, they just want one real expert to check the work and put their name on it)"

PRD outline — Prototype #30: 90% automated, 10% human sign-off

Problem: Clients want deliverables that feel expert-reviewed, not AI-generated. They do not care who did the heavy lifting; they care that a real expert checks the work and takes responsibility. AI workflows create trust gaps: outputs are fast but lack accountability, review, and a named owner.

User: A small expert-led service team or solo consultant using AI to produce drafts, analyses, reports, or deliverables, then personally reviewing and signing off before client delivery.

Core loop:
1. AI generates a complete draft from client inputs, templates, and source materials.
2. Human expert reviews the draft, edits key claims, adds judgment, and approves it.
3. The signed-off deliverable is delivered with a clear “reviewed by” owner and optional audit trail.

What to build first: Single HTML page that simulates the workflow. It should have:
- Client brief input box
- AI draft output panel
- Human review checklist: factual accuracy, tone, risk, missing context, final approval
- “Sign off” button that marks deliverable as expert-reviewed
- Simple status: Draft → Reviewed → Approved → Delivered
- Visible reviewer name and timestamp

What NOT to build: No real AI integration, no billing, no CRM, no multi-user permissions, no version history, no client portal, no complex compliance, no dashboard, no mobile app, no backend database. Do not make the product about AI quality; make it about human accountability.

Success check: A user can paste a brief, receive a draft, edit or approve it, and see a clear expert sign-off artifact. The prototype should make human review feel like the product’s value, not an optional step. If the reviewer can confidently say, “I checked this and I stand behind it,” the model works.
