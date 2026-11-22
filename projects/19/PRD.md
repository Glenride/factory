# PRD — #19 A human on the hook

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static page is not a real app; it cannot be sold or shipped as a product. Narrow scope to Hookline Review, a paid accountable-review app where users submit deliverables, pay through Stripe, and a named human reviews, signs, and responds to incidents.

Source thesis: "build for someone taking the blame. AI can write the contract or read the scan, but a machine can't look you in the eye when it goes wrong. People still pay for a human on the hook."

App name: Hookline Review.

Stack: factory Laravel starter kit, shared Albert Pass WorkOS auth, per-app Stripe billing, shared iMac-hosted Postgres database, iMac-hosted PHP/nginx app.

Problem: AI-assisted deliverables need a named human who can be questioned when work goes wrong.

User: Buyers of AI-assisted work where trust matters: vendor contracts, medical scans, financial advice, project plans, compliance reviews.

Concrete first use case: Lena, a 34-year-old small vendor-contract operator in Austin who needs a vendor contract checked before signing.

Core loop: 1. User submits a deliverable draft. 2. Stripe payment unlocks human review. 3. A named reviewer signs off and responds to incidents.

Out of scope: AI model training, legal liability, claims processing, identity verification, mobile app, chatbot, full CRM, automated escalation, deep compliance workflows.

## App pages
| Page | Purpose | Real actions |
|---|---|---|
| Landing | Explains paid human review and shows pricing, rules, and entry points. | Sign in opens WorkOS; Pricing opens Billing; View rules opens Rules; Start review opens Sign-in then Deliverable intake. |
| Sign-in | WorkOS authentication entry point through shared Albert Pass. | Sign in redirects to Dashboard or Review queue based on role; sign out returns to Landing. |
| Dashboard/home | Shows the signed-in user's deliverables and account status. | Create deliverable opens intake; each deliverable row opens detail; billing status links to Billing; incidents link to Incident report. |
| Deliverable intake | Captures a deliverable for review. | Title, task text, deadline, risk level, draft text, contact info fields save deliverable; Submit applies rule tables and redirects to detail. |
| Deliverable detail | Shows the deliverable, reviewer, status, liability statement, and payment state. | Pay button opens Stripe Checkout; Incident button opens Incident report; reviewer notes update in shared database. |
| Review queue | Lets reviewers process assigned deliverables. | Mark reviewed, add notes, sign off, set liability statement; each action updates deliverable status and review record. |
| Incident report | Records "this went wrong" issues. | Submit issue, description, severity, requested fix; reviewer response updates incident status and appears on detail. |
| Incident detail | Shows one incident and its response history. | Reviewer adds response; status changes to open, resolved, or closed; response appears on deliverable detail. |
| Rules page | Displays seed rules and sample values. | Read-only tables; no editing; used by intake and detail pages. |
| Settings/account | Manages user profile and payment history. | Save profile fields to shared database; view Stripe payment records; sign out via WorkOS. |
| Billing | Manages Stripe plans and payment status. | Choose plan, pay for deliverable, view invoices, manage subscription; Stripe webhook updates deliverable status. |
| Payment history | Lists Stripe payments and failed payment retries. | Retry payment opens Stripe Checkout; invoice links open Stripe invoice URLs; status updates from webhook. |
| Reviewer onboarding | Lets factory admin provision human reviewers. | Add reviewer name, role, email, active status; assign deliverables; deactivate reviewer updates queue. |
| Reviewer profile | Shows reviewer availability and sign-off history. | Reviewer updates availability; assigned deliverables open detail; completed reviews appear in history. |
| Admin audit | Shows workflow and Stripe webhook events. | View deliverable events, webhook events, reviewer assignments, and incident responses; no destructive actions. |

## Data model
All app tables live in the shared iMac-hosted Postgres database, namespaced with `hookline_`; the app connects via env config and can be disconnected without losing the app itself. There is no per-app database.

Shared database stores deliverables, reviews, incidents, payments, rules, seed data, reviewer assignments, Stripe product records, webhook events, audit events, and app profile fields. Browser stores only WorkOS session cookie and transient form state; no localStorage persistence.

| Table | Columns | Purpose |
|---|---|---|
| hookline_deliverables | id, user_id, title, deliverable_type, task_text, deadline, risk_level, draft_text, assigned_reviewer_id, status, paid_status, created_at, updated_at | stores submitted deliverables and workflow status |
| hookline_reviewers | id, user_id, name, role, email, active, created_at | stores named human reviewers linked to WorkOS users |
| hookline_reviews | id, deliverable_id, reviewer_id, status, liability_statement, signed_at, notes, created_at | stores human review, sign-off, and liability statement |
| hookline_incidents | id, deliverable_id, user_id, reviewer_id, description, severity, status, reviewer_response, created_at, resolved_at | stores incident reports and responses |
| hookline_incident_responses | id, incident_id, reviewer_id, response, created_at | stores reviewer responses to incidents |
| hookline_payments | id, deliverable_id, stripe_payment_id, stripe_subscription_id, amount, plan, status, created_at | stores Stripe payment status for each deliverable |
| hookline_user_profiles | user_id, display_name, company, contact_email, role, created_at | stores app-specific profile fields linked to WorkOS user ID |
| hookline_rules | id, rule_type, keyword, deliverable_type, liability_statement, incident_behavior, active | stores seed rules used to classify deliverables and liability statements |
| hookline_seed_data | id, field, value, created_at | stores sample values shipped on day one |
| hookline_reviewer_assignments | id, deliverable_id, reviewer_id, assigned_at, status | stores reviewer assignment and queue status |
| hookline_reviewer_availability | id, reviewer_id, max_deliverables, active_hours, created_at | stores reviewer capacity and availability |
| hookline_stripe_products | id, stripe_product_id, plan, active, created_at | stores per-app Stripe product references |
| hookline_stripe_prices | id, stripe_price_id, amount, currency, plan, active, created_at | stores per-app Stripe price references |
| hookline_webhook_events | id, stripe_event_id, event_type, payload, received_at, processed_at | stores Stripe webhook events for audit and idempotency |
| hookline_deliverable_events | id, deliverable_id, event_type, actor_user_id, note, created_at | stores audit trail for deliverable workflow changes |

Seed rule tables ship on day one:

| deliverable_type_rules | keyword | deliverable_type |
|---|---|---|
| vendor contract | vendor contract, contract, vendor | Vendor contract draft |
| medical scan | scan, medical, radiology | Medical scan summary |
| financial advice | financial, investment, loan | Financial advice summary |
| project plan | project plan, schedule | Project plan summary |
| compliance review | compliance, audit | Compliance review summary |
| default | anything else | Vendor contract draft |

| liability_rules | risk_level | human_panel | liability_statement | incident_behavior |
|---|---|---|---|---|
| AI draft only | AI draft only | No human sign-off | No human liability in this sample | Incident form opens and saves incident to database |
| human review | human review | Maya Chen, Operations Reviewer, Reviewed | Sample human reviewed this deliverable; no real liability in this prototype | Incident form opens and saves incident to database |
| human accountable | human accountable | Maya Chen, Operations Reviewer, Accountable | Sample human is accountable for this sample deliverable | Incident form opens and saves incident to database |

Sample dataset ships as seed data:

| Field | Sample value |
|---|---|
| Sample AI draft | Vendor contract draft: Section 3 limits liability to 12 months and requires 30-day notice for termination. |
| Sample human name | Maya Chen |
| Sample human role | Operations Reviewer |
| Sample review status | Reviewed |
| Sample liability statement | I am accountable for this sample deliverable. |
| Sample incident response | Maya Chen will review the issue and provide a fix. |

## Auth
Sign-in is through the shared Albert Pass WorkOS application, Albert Pass by Glenride, one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.

| Role | Can do |
|---|---|
| Visitor | View landing, pricing, rules, and sign in. |
| Signed-in free user | Create deliverables, view own deliverables, view rules, open incidents, but cannot receive human sign-off. |
| Paying user | Pay for a deliverable, receive human review, see sign-off, and get incident response. |
| Reviewer | Access Review queue, mark reviewed, add notes, sign off, set liability statement, and respond to incidents. |
| Factory admin | Provision reviewers, assign deliverables, deactivate reviewers, and view audit events. |

## Billing
Stripe is per-app and built into the factory Laravel starter kit; this app uses its own Stripe products, prices, and webhook secret.

| Plan | Price | What it unlocks | Stripe behavior |
|---|---|---|---|
| Free | $0 | Account, deliverable intake, rules, incident reporting, no human sign-off | No Stripe charge |
| Standard | $150 per deliverable review | Human review, sign-off, incident response | Stripe Checkout or subscription; webhook marks deliverable paid and assigns reviewer |
| Premium | $500 per deliverable review | Human review, priority sign-off, detailed notes, incident response | Stripe Checkout or subscription; webhook marks deliverable paid and assigns reviewer |

On payment/subscribe: Stripe webhook marks deliverable paid, assigns reviewer, unlocks sign-off, and updates Dashboard.
On cancel: future review entitlements end; existing paid reviews remain completed; unpaid deliverables return to draft status.
On failed payment: deliverable remains unpaid, no sign-off is allowed, Stripe webhook sets status failed, and Dashboard shows a retry button.

## Hosting
Live URL per app: https://hookline.review.local.
The app is served live from the iMac using the factory Laravel starter kit on iMac-hosted PHP/nginx.
The shared Postgres database is on the same iMac and is reached through env config.
Env config: APP_URL, DB_HOST, DB_DATABASE, DB_USER, DB_PASSWORD, STRIPE_SECRET_KEY, STRIPE_WEBHOOK_SECRET, WORKOS_CALLBACK_URL.
No hard-coded URLs are used; changing env config disconnects the app from the shared database without removing the app.

## What the real build adds
WorkOS sign-in through Albert Pass replaces the static page's no-login demo.
Stripe billing replaces hardcoded pricing with real payment status.
Shared Postgres tables replace localStorage persistence.
Deliverable intake, review queue, sign-off, and incident tracking replace hardcoded panels.
Rule tables and seed data replace hardcoded keyword maps and sample values.
Reviewer accounts and payment records make the human-on-the-hook promise operational.
Reviewer onboarding and audit events make accountability traceable.
The starter kit theme config applies the app brand across all pages.

## Monetization
Buyer: Lena, a 34-year-old small vendor-contract operator in Austin who needs a vendor contract checked before signing.
Price: $150–$500 per reviewed deliverable (proposal; unverified).
What paying adds beyond the free page: a real named human reviews, signs, and answers when it breaks.
First paid test: Lena pays $150 for a reviewed vendor-contract deliverable by Dec 15, 2026.

## Distribution
First channel: Den pilot community; first named customer: Lena, a small vendor-contract operator in Austin.

## Success check
Lena pays $150 for a reviewed vendor-contract deliverable outside the static page and can name the human who signed it. Secondary usage counts: deliverables created, reviews completed, incidents opened.

## Preproduction branding: Hookline Review
App name: Hookline Review.
Logo/mark direction: a red hook-shaped seal over a contract page with a signature stroke.
Color palette: Ink #162332, Signal #E45735, Paper #F6F7F9, Seal #2F7D6E.
Typography pairing: Space Grotesk for headings, IBM Plex Sans for body.
Voice/tone: plain, accountable, direct; the app says "A named person reviewed this" and avoids hype.
Brand values are applied through the starter kit theme config; no image files are required.
