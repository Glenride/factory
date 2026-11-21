# PRD — #19 A human on the hook

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for someone taking the blame. AI can write the contract or read the scan, but a machine can't look you in the eye when it goes wrong. People still pay for a human on the hook."

PRD outline — Prototype #19: Human on the hook

Problem: AI can draft contracts, read scans, summarize risks, and produce deliverables, but when something goes wrong, no machine can take responsibility. People pay for a named human who can be blamed, questioned, and held accountable.

User: Buyers of AI-assisted work where trust matters: legal drafts, medical scans, financial advice, vendor contracts, project plans, compliance reviews. They want speed from AI but accountability from a person.

Concrete first use case: Lena, a 34-year-old small vendor-contract operator in Austin who needs a vendor contract checked before signing.

Core loop in 3 steps:
1. The page shows a sample AI draft (hardcoded), a sample accountable-human panel (name, role, review status, liability statement), and a “This went wrong” form that saves to localStorage. No real draft is generated and no real human is on the other side.
2. The page selects the sample draft using this hardcoded keyword map:

   | Task text contains | Sample draft shown |
   |---|---|
   | “vendor contract”, “contract”, “vendor” | Vendor contract draft |
   | “scan”, “medical”, “radiology” | Medical scan summary |
   | “financial”, “investment”, “loan” | Financial advice summary |
   | “project plan”, “schedule” | Project plan summary |
   | “compliance”, “audit” | Compliance review summary |
   | anything else | Vendor contract draft |

3. The page selects the accountable-human panel using this hardcoded risk table:

   | Risk level selected | Human panel shown | Liability statement shown | “This went wrong” behavior |
   |---|---|---|---|
   | “AI draft only” | “No human sign-off in this sample” | “No human liability in this sample” | Form opens and saves incident to localStorage |
   | “human review” | “Maya Chen, Operations Reviewer, Reviewed” | “Sample human reviewed this deliverable; no real liability in this prototype” | Form opens and saves incident to localStorage |
   | “human accountable” | “Maya Chen, Operations Reviewer, Accountable” | “Sample human is accountable for this sample deliverable” | Form opens and saves incident to localStorage |

Hardcoded sample dataset written into the page:

| Field | Sample value |
|---|---|
| Sample AI draft | “Vendor contract draft: Section 3 limits liability to 12 months and requires 30-day notice for termination.” |
| Sample human name | “Maya Chen” |
| Sample human role | “Operations Reviewer” |
| Sample review status | “Reviewed” |
| Sample liability statement | “I am accountable for this sample deliverable.” |
| Sample incident response | “Maya Chen will review the issue and provide a fix.” |

What to build first: single static HTML page with:
- Intake form: task, deadline, risk level, contact info.
- AI draft preview: hardcoded sample draft selected by the keyword map above.
- “Accountable human” panel: hardcoded sample human panel selected by the risk table above.
- “This went wrong” button that opens a form and saves the incident to localStorage.
- Trust badge: “A human is on the hook.” (sample badge only; no real human on the other side)
- localStorage only persistence. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app.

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
- Server, backend, accounts/login, payments, chatbot, database, live data, multi-user, mobile app.

Monetization:
- Buyer: Lena, a 34-year-old small vendor-contract operator in Austin who needs a vendor contract checked before signing.
- Price: $150–$500 per reviewed deliverable (proposal; unverified).
- What paying adds beyond the free page: a real named human reviews, signs, and answers when it breaks.
- First paid test: Lena pays $150 for a reviewed vendor-contract deliverable by Dec 15, 2026.

Distribution: First channel: Den pilot community; first named customer: Lena, a small vendor-contract operator in Austin.

Success check: Lena pays $150 for a reviewed vendor-contract deliverable outside the static page and can name the human who signed it. Secondary usage counts: form submissions and localStorage incident entries.

Note: Overlap with #30: #19 is the buyer-facing trust badge; #30 is the operator workflow that produces a signed-off deliverable. Keep both, but say so in each PRD.
