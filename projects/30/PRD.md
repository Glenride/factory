# PRD — #30 90% automated, 10% human sign-off

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the 90% automated, 10% human sign-off model (clients don't actually care if AI did the heavy lifting, they just want one real expert to check the work and put their name on it)"

PRD outline — Prototype #30: 90% automated, 10% human sign-off

Problem: Clients want deliverables that feel expert-reviewed, not AI-generated. They do not care who did the heavy lifting; they care that a real expert checks the work and takes responsibility. AI workflows create trust gaps: outputs are fast but lack accountability, review, and a named owner.

User: A small expert-led service team or solo consultant using AI to produce drafts, analyses, reports, or deliverables, then personally reviewing and signing off before client delivery.

Core loop:
1. The page contains a hardcoded draft dataset. When a user enters a brief, the page selects a draft using the keyword map below. No real AI is called.
2. Human expert reviews the draft, edits key claims, adds judgment, and approves it using the checklist scoring table below.
3. The signed-off deliverable is delivered with a clear “reviewed by” owner and a local audit trail stored in browser localStorage.

What to build first: Single HTML page that simulates the workflow. The factory builds ONE static HTML page: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence. It should have:
- Client brief input box
- Draft output panel: hardcoded sample draft, not real AI
- Human review checklist: factual accuracy, tone, risk, missing context, final approval
- “Sign off” button that marks deliverable as expert-reviewed only when the checklist rule is satisfied
- Simple status: Draft → Reviewed → Approved → Delivered
- Visible reviewer name and timestamp
- Local audit trail stored in browser localStorage

Hardcoded draft dataset written into the page:

| Brief keyword | Hardcoded draft shown |
|---|---|
| “proposal”, “client”, “deliverable” | “Proposal draft: This deliverable outlines the client’s goal, recommended next steps, and expected outcome. It is ready for expert review.” |
| “report”, “analysis”, “metrics” | “Report draft: This deliverable summarizes the client’s situation, key findings, and recommended action. It is ready for expert review.” |
| “policy”, “memo”, “risk” | “Memo draft: This deliverable explains the issue, identifies risks, and recommends a decision. It is ready for expert review.” |
| any other brief | “Generic draft: This deliverable is based on the client brief and is ready for expert review.” |

Keyword map:

| User brief contains | Draft selected |
|---|---|
| proposal, client, deliverable | Proposal draft |
| report, analysis, metrics | Report draft |
| policy, memo, risk | Memo draft |
| none of the above | Generic draft |

Human review checklist scoring table:

| Checklist item | Pass condition | Status effect |
|---|---|---|
| Factual accuracy | Reviewer checks “Factual accuracy checked” | Draft becomes Reviewed |
| Tone | Reviewer checks “Tone checked” | Draft becomes Reviewed |
| Risk | Reviewer checks “Risk checked” | Draft becomes Reviewed |
| Missing context | Reviewer checks “Missing context checked” | Draft becomes Reviewed |
| Final approval | Reviewer checks “Final approval” and enters reviewer name | Draft becomes Approved |
| Delivery | Reviewer clicks “Delivered” after approval | Deliverable becomes Delivered |

Status rule:

| State | Rule |
|---|---|
| Draft | Initial state when the page loads or a new brief is entered |
| Reviewed | At least one checklist item is checked |
| Approved | All checklist items are checked and reviewer name is filled in |
| Delivered | Approved state plus “Delivered” button clicked |

What NOT to build: No real AI integration, no billing, no CRM, no multi-user permissions, no version history, no client portal, no complex compliance, no dashboard, no mobile app, no backend database, no server, no accounts/login, no payments, no chatbot, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence. Do not make the product about AI quality; make it about human accountability.

Monetization:
- Buyer: Dana, a solo consultant using AI drafts for client deliverables.
- Price: $250 per signed-off deliverable (proposal); $126/hr review rate (proposal).
- What paying adds beyond the free page: a real named expert reviews, edits, signs, and stands behind the deliverable.
- First paid test: Dana pays $250 for one signed-off deliverable by Dec 5, 2026.

Distribution: First channel: the Den; first named customer/community: Dana, a solo consultant in the Den.

Success check: Dana signs a pilot and pays $250 for one signed-off deliverable by Dec 5, 2026, and the reviewer can say “I checked this and I stand behind it.” Secondary usage counts: 10 reviewers complete the workflow on the static page.

Note: Overlap with #19: #30 is the operator workflow that produces a signed-off deliverable; #19 is the buyer-facing trust badge. Keep both, but say so in each PRD.
