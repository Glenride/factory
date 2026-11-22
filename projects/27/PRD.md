# PRD — #27 Agents that sit on hold for you

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The thesis cannot be fully automated phone-holding on the decided Laravel/WorkOS/Stripe stack without telephony integration. Narrow scope to a real human-in-the-loop hold service: the app captures the task, assigns a human agent, records the call outcome, and bills for completed calls.

Source thesis: "build for agents that sit on hold for you (canceling a gym membership, fighting a medical bill, haggling with your internet provider, aint nobody got time for that)"

## Decided stack
- Base: factory Laravel starter kit (branch starter-kit) with WorkOS auth and Stripe billing built in.
- Auth: shared Albert Pass WorkOS application; this app registers only its callback/redirect URL under it; no per-app WorkOS client ID or API key is created.
- Billing: Stripe per app with its own Stripe products, prices, and webhook secret.
- Database: shared iMac-hosted Postgres; app tables are namespaced with `hold_agent_`.
- Hosting: live URL served from the iMac; env config points to the shared database and app brand theme.

## App pages
- Landing: explains the service, shows pricing, links to WorkOS sign-in, and displays sample scenarios from seed rules.
- Sign-in: WorkOS sign-in page; after callback, redirects to dashboard or billing if the user has no plan.
- Dashboard/home: lists the user's tasks, shows status, lets the user create a new task, and displays paid tasks with outcomes.
- New task: form with title, category, provider, phone number, account number, desired outcome, constraints, notes, and optional outcome document upload; submit creates a task in the shared database; if the user has credits, it is queued for an agent, otherwise it remains draft.
- Task detail: shows task status, agent transcript, outcome, needs-user alert, approve/reject buttons for offers, and a "Mark resolved" button that closes the task.
- Agent desk: staff-only page that lists assigned tasks, lets an agent update status, enter transcript lines, record outcome, mark needs-user, and attach a receipt or confirmation document.
- Outcome inbox: user page listing completed tasks, receipts, transcripts, and next-step checklists returned by agents.
- Attachments: lists uploaded receipts, confirmations, and bill PDFs; upload, download, and delete buttons call Laravel storage routes.
- Settings/account: profile, connected WorkOS email, billing plan, notification preferences, and link to Stripe customer portal.
- Billing: shows plans, Stripe checkout for $5 pay-per-call or $19/month, subscription status, invoices, and cancel/renew controls.
- Rule editor: admin-only page that lets staff edit keyword rules, scenario outcomes, hold seconds, and needs-user alerts without redeploying code.
- Help page: explains what the agent does, what the user must provide, how payment works, and how outcomes are delivered.
- Every button and field on these pages calls a Laravel route, WorkOS action, Stripe action, or database update; no disabled controls remain.

## Core flows
- Task creation: user fills the form, Laravel validates required fields, inserts a task row, and redirects to task detail.
- Payment: user clicks Stripe checkout, Stripe webhook updates `hold_agent_payments` and credits, and task status changes to queued.
- Agent assignment: admin or auto-assign sets `assigned_agent_id`, and the agent desk shows the task to the assigned agent.
- Needs-user: agent sets `needs_user`, task detail shows the required action, user uploads or approves, and the event is logged.
- Outcome delivery: agent records outcome and document, user downloads it from attachments, and task is marked completed.
- Rule application: rule editor changes `hold_agent_rules`; task detail uses rules to show alerts and expected hold time.
- Billing cancel: Stripe webhook stops future credits; billing page shows status, invoices, and renewal controls.
- Role change: admin changes role in settings; Laravel middleware enforces agent desk and rule editor access.

## Data model
- Shared database: all app tables live in the shared iMac-hosted Postgres database, namespaced with `hold_agent_`; the app connects via env config and can be disconnected without losing the app.
- `hold_agent_users`: stores WorkOS user ID, email, role (`user`, `agent`, `admin`), plan status, credits, notification_preferences, created_at.
- `hold_agent_tasks`: stores id, user_id, title, category, provider, phone_number, account_number, desired_outcome, constraints, notes, status, outcome, needs_user, assigned_agent_id, created_at, updated_at.
- `hold_agent_transcripts`: stores id, task_id, line, timestamp, agent_id, created_at.
- `hold_agent_rules`: stores id, keyword, scenario, hold_seconds, outcome, needs_user, alert_rule, created_at.
- `hold_agent_scenarios`: stores id, name, keywords, hold_seconds, outcome, needs_user, transcript_seed, created_at.
- `hold_agent_payments`: stores id, user_id, task_id, stripe_payment_id, plan, amount, status, credits_granted, created_at.
- `hold_agent_documents`: stores id, task_id, filename, storage_path, mime_type, uploaded_by, created_at.
- `hold_agent_events`: stores id, task_id, actor_id, event_type, message, created_at.
- `hold_agent_tasks.status`: enum values are `draft`, `queued`, `in_progress`, `needs_user`, `completed`, and `failed`.
- `hold_agent_documents.storage_path`: points to PHP host storage; download routes check task ownership before serving files.
- `hold_agent_payments.status`: mirrors Stripe webhook status for completed, failed, refunded, and pending payments.
- `hold_agent_events`: audit trail for status changes, uploads, approvals, refunds, and agent assignments.
- Local browser only: transient form state and preview of an uploaded file before submit; all submitted task data, transcripts, rules, payments, and documents are stored in the shared database.
- Seed data ships day one: three scenarios and their rules are inserted by migrations.

## Seed data and rules
| Scenario | Keywords | Hold seconds | Outcome | Needs user | Transcript seed |
|---|---|---:|---|---|---|
| Gym cancellation | gym, cancel, membership | 187 | Cancellation confirmed | No | Dialing gym support line; On hold 3:07; IVR option 2 selected; Agent says cancellation confirmed; Outcome: cancellation confirmed; Needs user: none |
| Medical bill dispute | medical, bill, dispute | 340 | Dispute opened | Yes: upload bill | Dialing medical billing line; On hold 5:40; Escalation to billing specialist; Agent asks for bill number; Outcome: dispute opened; Needs user: upload bill |
| Internet bill haggle | internet, provider, haggle | 245 | Offer received | Yes: approve offer | Dialing internet provider line; On hold 4:05; Agent asks for lower rate; Provider offers $10 discount; Outcome: offer received; Needs user: approve offer |

| Rule | Trigger | Alert shown |
|---|---|---|
| Escalation | transcript contains "escalation" | Yes: needs-user alert |
| Needs user | transcript contains "needs user" | Yes: needs-user alert |
| Offer below constraint | transcript contains "offer" and user constraint is below offer | Yes: approve/reject prompt |
| Confirmed | transcript contains "confirmed" | No: outcome only |

## Task lifecycle
- Draft: user creates a task but has not paid; task is visible only to the user.
- Queued: user pays or has credits; task is assigned to an agent.
- In progress: agent calls the provider and enters transcript lines.
- Needs user: agent records a blocker and the user must upload, approve, or reject.
- Completed: agent records outcome, receipt, or checklist; user can mark resolved.
- Failed: agent records inability to complete; user sees reason and can retry.

## Auth
- Visitor: can view landing, pricing, sample scenarios, and sign in.
- Signed-in free user: can create task drafts, view own tasks, see expected hold time from seed rules, and submit a task for review.
- Paying user: can submit a paid task, receive an assigned human agent, view the real transcript/outcome, approve/reject offers, and download receipts.
- Agent: can access agent desk, update task status, enter transcript lines, record outcome, attach documents, and mark needs-user.
- Admin: can edit rules, scenarios, user roles, and billing plans.
- WorkOS handles sign-in through the shared Albert Pass WorkOS application; this app registers only its callback/redirect URL under that application.
- The starter kit stores the WorkOS user ID in `hold_agent_users`.
- Laravel middleware checks role before agent desk, rule editor, and admin settings routes.

## Billing
- Stripe plans: Pay-per-call $5 per completed call; Monthly $19 for up to 3 completed calls.
- On subscribe: Stripe checkout creates subscription or one-time payment, webhook grants credits, task becomes eligible for agent assignment.
- On cancel: Stripe subscription stops future credits; existing paid tasks remain visible and completed outcomes remain accessible.
- On failed payment: Stripe webhook marks payment failed, task stays unassigned, user sees retry link, no agent call is scheduled.
- Billing page: shows plan, credits, invoices, Stripe customer portal link, and cancel/renew controls.
- Credits: each completed call consumes one credit; monthly plan grants three credits.
- Refunds: only for tasks marked failed by an agent before completion.
- Stripe products are created in the app's Stripe account; WorkOS remains shared across factory apps.

## Monetization
- Buyer: Maya, 34, remote support manager in Austin, with a recurring gym cancellation task she keeps postponing.
- Price: $5 per completed call (proposal, unverified); $19/mo for up to 3 calls (proposal, unverified).
- What paying adds beyond the free page: a real human agent makes the real call outside the browser and returns a written outcome, receipt, or next-step checklist.
- First paid test: Maya pays $5 for a real gym cancellation call, with outcome delivered by Dec 1, 2026.

## Distribution
- First channel: his X/Threads via the bot; first named customer/community: Maya, a busy Austin consumer, with the Den as the first community to test canned scenarios.

## Success check
- Maya signs a pilot and pays $5 for a real gym cancellation call and receives a clear outcome without calling herself.
- Secondary usage counts: task submissions, completed agent transcripts, paid tasks, and outcome views.

## What the real build adds
- WorkOS sign-in and role-based access replace the static page.
- Stripe billing replaces the proposal-only pricing.
- Shared Postgres persistence replaces browser-only storage and hardcoded page data.
- Agent desk replaces demo transcript text with recorded human call outcomes.
- Rule tables replace hardcoded scenario JS.
- Billing portal, invoices, credits, and task status replace static pricing panels.
- Outcome inbox replaces the single-page status panel.
- Admin rule editor replaces hardcoded scenario data.
- Attachments page replaces the static demo's document list with real uploaded receipts and confirmations.

## Hosting
- Live URL per app: the Laravel starter kit runs live on the iMac with HTTPS.
- The app connects to the shared iMac-hosted Postgres database through env config.
- If the env config is removed, the app stops pointing at the shared database; the app code remains intact.
- The starter kit handles WorkOS auth and Stripe billing integration.
- Brand values are applied through the starter kit's theme config.
- URLs, database credentials, and Stripe webhook secrets are env-driven, not hard-coded.

## Stack fit
- Buildable: Laravel starter kit supports pages, auth, billing, database persistence, file uploads, and admin roles.
- Sellable: Maya pays $5 for a completed human agent call or $19/month for up to 3 calls.
- Shippable: a real user signs in, submits a task, pays, receives an outcome, and can view receipts.
- Not in scope: automated dialing, live IVR navigation, voice synthesis, mobile app, CRM integrations, or real-time call recording.

## Acceptance criteria
- User can sign in with WorkOS and see a dashboard.
- User can create a task and submit it.
- User can pay through Stripe and receive credits.
- Agent can assign a task, enter transcript lines, and mark outcome.
- User can see outcome, approve/reject offers, and download documents.
- Admin can edit rules and scenarios.
- Billing page shows plan, credits, invoices, and cancel controls.
- Task status changes are visible in dashboard and task detail.
- Agent can upload a receipt and user can download it.
- No page contains dead buttons or unfinished controls.

## Error states
- Missing provider phone number: task cannot be assigned until user adds it.
- Missing account number: agent marks needs-user and asks user to upload or enter it.
- Failed Stripe payment: task remains unassigned and user sees retry link.
- Agent cannot complete call: task marked failed with reason and refund eligibility.
- Database connection missing: app shows configuration error and does not crash silently.
- Invalid file type: upload is rejected with a clear message and no file is stored.
- Expired Stripe webhook: app logs the event and does not grant credits.

## Data retention
- Task data is retained until the user deletes the task or the account is closed.
- Documents are stored on the PHP host and referenced in the shared database.
- Stripe payment records are retained for billing and support.
- WorkOS user records are managed by WorkOS; app stores only app-specific role and billing fields.
- Event logs are retained for audit and support.

## Security
- WorkOS authentication protects all app pages except landing, pricing, and help.
- Agent desk is restricted to users with role `agent` or `admin`.
- Rule editor is restricted to `admin`.
- Stripe webhooks validate payment events before granting credits.
- File uploads are validated by MIME type and stored outside public web paths.
- Laravel CSRF protection is enabled on task, billing, and settings forms.
- Role checks are enforced before agent desk, rule editor, and admin settings routes.

## Build notes
- Use the factory Laravel starter kit as the base.
- Add app-specific migrations with `hold_agent_` table prefixes.
- Add WorkOS role handling for `user`, `agent`, and `admin`.
- Add Stripe products for Pay-per-call and Monthly plan.
- Add agent desk routes for task assignment, transcript entry, and outcome recording.
- Add billing routes for checkout, invoices, credits, and customer portal.
- Add admin routes for rule editing and scenario management.
- Add attachment upload, download, and delete routes with storage validation.
- Add Laravel middleware for role checks and shared database connection config.

## Preproduction branding: HoldKeeper
- Name: HoldKeeper
- Logo/mark direction: a telephone handset inside a shield outline, with a small clock dot on the handset to signal waiting time.
- Color palette: Deep Slate #17233B, Signal Amber #F2A654, Paper Cream #F6F2E8, Quiet Green #2E7D62.
- Typography pairing: Inter for UI text, IBM Plex Mono for task IDs, hold timers, and transcript timestamps.
- Voice/tone: calm, plain, and direct; the app says what happened, what is needed, and what the user can do next.
- Brand is applied through the starter kit's theme config.
- No image files are specified; brand values are theme config values.
