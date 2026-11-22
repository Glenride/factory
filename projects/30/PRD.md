# PRD — #30 90% automated, 10% human sign-off

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for the 90% automated, 10% human sign-off model (clients don't actually care if AI did the heavy lifting, they just want one real expert to check the work and put their name on it)"

Open question: None.
The idea is viable as a real Laravel app using deterministic draft templates, WorkOS auth, Stripe billing, and the shared iMac Postgres database.
The smallest viable slice is: sign-in, deliverable creation, deterministic draft generation, human checklist, audit trail, Stripe unlock, and live URL.

Problem: Clients want deliverables that feel expert-reviewed, not AI-generated.
They do not care who did the heavy lifting; they care that a real expert checks the work and takes responsibility.
AI workflows create trust gaps: outputs are fast but lack accountability, review, and a named owner.

User: A small expert-led service team or solo consultant using AI to produce drafts, analyses, reports, or deliverables.
The user personally reviews and signs off before client delivery.

Core loop:
1. A signed-in user creates a deliverable with a client brief, client name, and due date.
2. The app selects a draft template from keyword rules and fills the deliverable with a deterministic draft.
3. The reviewer checks factual accuracy, tone, risk, missing context, and final approval.
4. The reviewer enters their name and signs off only when the checklist rules pass.
5. The deliverable can be marked delivered and exported as an audit trail.
6. Payment unlocks the sign-off and delivery actions.

## App pages
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the sign-off workflow and routes users to sign in. | "Sign in with Albert Pass" opens WorkOS; "Start a deliverable" redirects to sign-in. |
| Sign-in | Authenticates users through the shared Albert Pass WorkOS application. | WorkOS callback creates or updates a local user record and redirects to dashboard. |
| Dashboard/home | Shows deliverables, statuses, recent audit events, and quick actions. | "New deliverable" opens the create page; status chips filter the list; each deliverable opens its detail page. |
| Deliverables | Lists all deliverables for the signed-in user. | Search filters by client, status, and date; "Open" links to detail; "New" creates a deliverable. |
| New deliverable | Captures the client brief and creates a deliverable record. | Brief, client name, due date, and reviewer name are saved; "Generate draft" applies keyword rules and stores the draft body. |
| Deliverable detail | Shows the draft, status, reviewer, checklist, and delivery controls. | Draft text is editable; "Save draft" persists edits; "Sign off" runs checklist rules; "Delivered" changes status only after approval. |
| Review checklist | Presents the human review items and pass conditions. | Each checkbox records a check event; status updates immediately; final approval requires all items checked and reviewer name present. |
| Review notes | Stores reviewer judgment and edit notes. | Reviewer adds notes; "Save notes" persists them; notes appear in audit trail and export. |
| Audit trail | Shows the timeline of draft generation, checks, sign-off, delivery, and payment. | Events are read from the database; "Download CSV" exports the deliverable's audit trail. |
| Settings/account | Shows the signed-in user, app preferences, and billing status. | Reviewer name, timezone, and default deliverable type are saved; "View billing" opens billing page. |
| Billing | Lets the buyer purchase sign-off unlocks with Stripe. | Stripe Checkout creates a payment; webhook records payment; unlocked deliverables can be approved and delivered. |
| Payment history | Shows Stripe payments and unlock status. | Payments are read from the database; each row shows plan, amount, status, and linked deliverable. |
| Export audit | Provides a CSV export for a deliverable. | The export button generates a CSV from audit_events, checklist_checks, and review_notes for that deliverable. |
| Help/status | Shows app status and support contact. | Displays database connection status, Stripe status, WorkOS status, and support email from env config. |

## Data model
All tables live in the shared iMac-hosted Postgres database and are namespaced by app.

| Table | Columns | Purpose |
|---|---|---|
| signoff_users | id, workos_user_id, email, name, role, created_at, updated_at | Maps WorkOS identity to app user |
| signoff_deliverables | id, user_id, client_name, brief, draft_body, status, reviewer_name, due_date, created_at, updated_at | Stores deliverable and current status |
| signoff_draft_templates | id, name, body, created_at | Stores seed draft bodies |
| signoff_keyword_rules | id, keyword, template_id, priority, created_at | Maps brief keywords to draft templates |
| signoff_checklist_items | id, name, pass_condition, required_for_approval, created_at | Stores checklist rules |
| signoff_checklist_checks | id, deliverable_id, checklist_item_id, checked_at, checked_by | Stores each human check |
| signoff_review_notes | id, deliverable_id, note, created_at, updated_at | Stores reviewer judgment and edit notes |
| signoff_audit_events | id, deliverable_id, event_type, actor_name, detail, created_at | Stores audit trail |
| signoff_payments | id, deliverable_id, stripe_payment_id, stripe_product_id, amount, plan, status, created_at | Stores Stripe payment unlocks |
| signoff_unlocks | id, deliverable_id, plan, stripe_payment_id, unlocked_at, revoked_at | Stores which deliverable is unlocked for sign-off |
| signoff_status_rules | id, state, rule, created_at | Stores status transition rules |
| signoff_app_settings | id, key, value, updated_at | Stores app-level env-derived settings such as support email and timezone defaults |
| signoff_export_jobs | id, deliverable_id, format, created_at, completed_at | Stores CSV export requests and completion status |

Seed data ships on day one: four draft templates, four keyword rules, six checklist items, and status rules.
Shared database stores users, deliverables, drafts, checks, audit events, payments, unlocks, review notes, settings, and export jobs.
Browser stores only transient UI state such as filters and unsaved form text; no audit or billing persistence is browser-only.
The app connects to the shared database via env config; disconnecting the env stops pointing at the shared database but does not remove the app code or Stripe/WorkOS configuration.

## Auth
Sign-in is through the shared Albert Pass WorkOS application, one WorkOS application for all factory apps.
This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
Visitor: can view landing and sign in.
Signed-in free user: can create deliverables, generate drafts, edit drafts, check review items, add review notes, view audit trail, and view billing status.
Paying user: can unlock one deliverable sign-off, mark Approved and Delivered, export signed audit trail, and use review-hour unlocks.
All deliverables are scoped to the signed-in user; no public deliverable access is allowed.
Free users cannot mark a deliverable Approved or Delivered without a Stripe unlock.

## Billing
Stripe is per-app and built into the factory Laravel starter kit.

| Plan | Price | Stripe behavior | What it unlocks |
|---|---|---|---|
| Free | $0 | No Stripe charge | Create deliverable, generate draft, review checklist, view audit trail |
| Pilot Deliverable | $250 one-time | Stripe Checkout product; webhook records payment | One deliverable can be Approved and Delivered; signed audit export |
| Review Hour | $126 one-time | Stripe Checkout product; webhook records payment | One expert review session unlock; reviewer can sign off one deliverable with review notes |

On subscribe: Stripe Checkout completes, webhook creates a payment row, unlock flag is set, and dashboard shows Paid.
On cancel: if checkout is abandoned, no unlock occurs; if refund is issued, unlock is revoked and deliverable returns to Reviewed.
On failed payment: Stripe returns failed, no payment row is created, deliverable remains Reviewed, and billing page shows the error.
Stripe products and prices are created per app; WorkOS is shared.
Webhook events update payment status and unlock status in the shared database.

## Hosting
Each app has a live URL served live from the iMac.
The Laravel app runs on the iMac and connects to the shared iMac-hosted Postgres database on the same machine.
Env config supplies APP_URL, DB_HOST, DB_NAME, DB_USER, DB_PASSWORD, WORKOS_CALLBACK_URL, STRIPE_PRODUCT_IDS, and STRIPE_WEBHOOK_SECRET.
No hard-coded URLs are used; all URLs come from env config.
The shared database is namespaced by app; there is no per-app database.
Disconnecting the app from the shared database stops the app from using it, but the app itself remains intact.
WorkOS callback URL is registered under the shared Albert Pass application.
Stripe webhook endpoint is registered per app.
The app is served as a live Laravel application, not a static prototype.

## What the real build adds
Server-side persistence replaces browser localStorage.
WorkOS auth replaces anonymous page use.
Stripe billing replaces static pricing text.
Status rules run on the server and update deliverable state in the database.
Audit trail is stored as database events, not browser-only history.
CSV export is generated from stored audit events.
Draft generation is deterministic from keyword rules stored in the database.
Payment unlocks are enforced before Approved and Delivered states.
Review notes are stored and included in audit exports.
Brand theme is applied through the starter kit's theme config.
The app is shippable as a live URL, not a static prototype.
The static prototype remains the design reference, not the product.

## Monetization
Buyer: Dana, a solo consultant using AI drafts for client deliverables.
Price: $250 per signed-off deliverable (proposal); $126/hr review rate (proposal).
What paying adds beyond the free page: a real named expert reviews, edits, signs, and stands behind the deliverable.
First paid test: Dana pays $250 for one signed-off deliverable by Dec 5, 2026.

## Distribution
First channel: the Den; first named customer/community: Dana, a solo consultant in the Den.

## Success check
Dana signs a pilot and pays $250 for one signed-off deliverable by Dec 5, 2026, and the reviewer can say “I checked this and I stand behind it.” Secondary usage counts: 10 reviewers complete the workflow on the live app.

## Rules and seed data
### Draft dataset
| Brief keyword | Draft shown |
|---|---|
| “proposal”, “client”, “deliverable” | “Proposal draft: This deliverable outlines the client’s goal, recommended next steps, and expected outcome. It is ready for expert review.” |
| “report”, “analysis”, “metrics” | “Report draft: This deliverable summarizes the client’s situation, key findings, and recommended action. It is ready for expert review.” |
| “policy”, “memo”, “risk” | “Memo draft: This deliverable explains the issue, identifies risks, and recommends a decision. It is ready for expert review.” |
| any other brief | “Generic draft: This deliverable is based on the client brief and is ready for expert review.” |

### Keyword map
| User brief contains | Draft selected |
|---|---|
| proposal, client, deliverable | Proposal draft |
| report, analysis, metrics | Report draft |
| policy, memo, risk | Memo draft |
| none of the above | Generic draft |

### Human review checklist scoring table
| Checklist item | Pass condition | Status effect |
|---|---|---|
| Factual accuracy | Reviewer checks “Factual accuracy checked” | Draft becomes Reviewed |
| Tone | Reviewer checks “Tone checked” | Draft becomes Reviewed |
| Risk | Reviewer checks “Risk checked” | Draft becomes Reviewed |
| Missing context | Reviewer checks “Missing context checked” | Draft becomes Reviewed |
| Final approval | Reviewer checks “Final approval” and enters reviewer name | Draft becomes Approved |
| Delivery | Reviewer clicks “Delivered” after approval | Deliverable becomes Delivered |

### Status rule
| State | Rule |
|---|---|
| Draft | Initial state when a new deliverable is created |
| Reviewed | At least one checklist item is checked |
| Approved | All checklist items are checked, reviewer name is filled in, and payment unlock exists |
| Delivered | Approved state plus “Delivered” button clicked |

### Automation rule
| Input | Automated action |
|---|---|
| Brief contains proposal/client/deliverable | Load Proposal draft template |
| Brief contains report/analysis/metrics | Load Report draft template |
| Brief contains policy/memo/risk | Load Memo draft template |
| Brief contains no mapped keyword | Load Generic draft template |

### Sign-off rule
| Condition | Effect |
|---|---|
| All checklist items checked | Deliverable can move to Approved |
| Reviewer name missing | Approval blocked |
| Payment unlock missing | Approval blocked |
| Approved state reached | Delivered button becomes available |

### Payment unlock rule
| Payment event | Unlock effect |
|---|---|
| Stripe payment succeeds | Deliverable unlock created |
| Stripe payment fails | No unlock created |
| Refund issued | Unlock revoked |
| Unlock revoked | Deliverable returns to Reviewed |

## Not in scope
No real AI integration.
No CRM.
No client portal.
No complex compliance.
No native mobile app.
No chatbot.
No localStorage-only persistence.
No dead hosting proposal.
No per-app WorkOS application, client ID, or API key.
No per-app database.
No hard-coded URLs.
No stubs, placeholders, dead buttons, or coming-soon pages.

## Preproduction branding: SignOff Desk
App name: SignOff Desk.
Logo/mark direction: a square ledger seal with a checkmark cut into the top-right corner; the mark is a geometric seal, not a generic icon.
Color palette: Ink #14213D, Paper #F7F4EE, Seal #C1443C, Graphite #6E7379, Sage #2F6F54.
Typography pairing: Fraunces for headings, IBM Plex Sans for body, IBM Plex Mono for audit timestamps.
Voice/tone: direct, accountable, and calm; it says “checked by a named expert” without hype.
Theme config: the starter kit theme uses these colors, fonts, and spacing values; no image files are required.
Identity: the app looks like a professional review desk, not a generic SaaS dashboard.
UI surfaces: checklist rows use Paper background, Ink text, and Seal accents for approved states.
Accessibility: Ink on Paper provides strong contrast; Graphite is used for secondary labels and timestamps.

Note: Overlap with #19: #30 is the operator workflow that produces a signed-off deliverable; #19 is the buyer-facing trust badge. Keep both, but say so in each PRD.
