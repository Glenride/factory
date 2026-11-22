# PRD — #37 Undo button for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis:
> "build for the "undo" button for agents. Giving an AI access to your inbox, calendar, or bank account is still terrifying. Whoever makes it safe to let go of the wheel wins."

Open question: None. Viable as Laravel app that records, executes, reverses, and audits agent actions without live bank/inbox/calendar integrations.

## Stack fit
- Backend: factory Laravel starter kit with WorkOS auth and Stripe billing.
- Auth: shared Albert Pass WorkOS application; app registers only its callback/redirect URL.
- Database: shared iMac-hosted Postgres; tables namespaced `undo_ledger_`.
- Billing: Stripe per app; no other billing provider.
- Hosting: live URL served from iMac; env-driven config.
- Not used: localStorage-only persistence, mock-only state.

## App pages
All buttons and fields call server endpoints; no stubs, placeholders, or dead buttons.
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains undo control and shows sample rules | Buttons: "Sign in" opens WorkOS; "Start sample action" redirects to sign-in before creating action. |
| Sign-in | Shared Albert Pass WorkOS sign-in | WorkOS callback creates/links WorkOS user to team workspace and redirects to dashboard. |
| Dashboard/home | Shows current action timeline, pending proposals, executed actions, reversible/irreversible status | Execute/Undo buttons call server endpoints, update DB, refresh timeline. |
| Action timeline | Lists every action with intent, target, expected effect, status, undo state | Clicking row opens action detail; filters applied server-side. |
| Action detail | Shows full action record, effect preview, undo rule, audit events | Execute writes effect; Undo applies rule; editable fields save only for proposed team-owned actions; Export downloads CSV if paid; Delete removes action and audit events. |
| Undo confirmation | Shows effect preview and undo reason before action | Execute/Undo buttons confirm server-side rule and write audit event. |
| Audit trail | Filters by team, date, status, reversibility, user | Export button returns CSV for paid teams; filters query shared DB. |
| Team workspace | Creates team, assigns members, shows webhook URL | Add member saves to DB; generate/revoke token updates DB; webhook URL generated from app URL. |
| Webhook settings | Shows team webhook endpoint, token status, recent submissions | Generate token creates row; revoke token disables intake; recent submissions read from DB. |
| Settings/account | Manages team name, members, webhook token, undo rule overrides, billing plan | Save updates shared DB; rule override changes Undo behavior for team-owned actions. |
| Billing | Shows plan status, Stripe checkout, subscription history, invoices, cancel/downgrade | Stripe checkout creates subscription; cancel/downgrade call Stripe and update plan status. |

## Core features
- Action intake: signed-in users or authenticated webhook create action with intent, target, expected effect, reversibility.
- Action execution: Execute changes status to executed and stores simulated effect.
- Undo control: Undo enabled only for reversible actions; irreversible shows block reason.
- Audit trail: every create, execute, undo, block, export, delete event stored with user, timestamp, status.
- Rule engine: shipped rules determine reversibility; team overrides apply only to team-owned actions.
- Export: audit trail CSV export available to paid teams.
- Webhook intake: paid teams POST JSON proposals to `/api/undo-ledger/actions`; app validates token and stores action.
- Team membership: owners add members; members execute/undo actions in their team.
- Billing gating: free users see sample actions and audit; paid teams get webhook, export, overrides, billing history.

## Data model
All app tables are Laravel migrations in shared iMac-hosted Postgres, namespaced by app with prefix `undo_ledger_`. The app connects via env config; the starter kit handles the connection; disconnecting stops pointing at shared DB without losing app. There is no per-app database.

| Table | Columns | Stores | Seed data |
|---|---|---|---|
| `undo_ledger_teams` | id, name, stripe_customer_id, plan, webhook_token, created_at | team identity, billing plan, webhook token | AcmeOps team with plan `paid_pilot` and webhook token `demo-token` |
| `undo_ledger_members` | id, workos_user_id, email, team_id, role, created_at | WorkOS user linked to team and role | demo user `caution@example.com` as team member |
| `undo_ledger_actions` | id, team_id, intent, target, expected_effect, status, reversible, undo_reason, created_by, executed_at, undone_at, created_at | agent action record and current status | three sample actions from rule table |
| `undo_ledger_action_rules` | id, action_type, intent, target, expected_effect, status, reversible, undo_behavior | shipped undo rules used by app | draft email, schedule meeting, move money rows |
| `undo_ledger_action_effects` | id, action_id, effect_type, payload, state, created_at | simulated effect state such as mock inbox/calendar/bank entry | sent email, calendar event, $500 transfer |
| `undo_ledger_audit_events` | id, action_id, event_type, user_id, status_before, status_after, reason, created_at | immutable audit trail for every action change | create/execute/undo/block events for sample actions |
| `undo_ledger_billing_plans` | id, team_id, stripe_product_id, stripe_price_id, plan_name, status, started_at, ended_at | Stripe plan status per team | free demo plan and $99/mo AcmeOps pilot plan |
| `undo_ledger_webhook_tokens` | id, team_id, token, status, created_at | webhook authentication for paid teams | demo token `demo-token` |
| `undo_ledger_rule_overrides` | id, team_id, action_type, reversible, undo_behavior, created_by, created_at | team-specific undo rule changes | none on day one |

Browser storage: only session cookies and UI filters; no localStorage persistence for actions, audit events, billing, or rules.

## Auth
- Visitor: can view landing and sample rules, cannot create, execute, undo, export, or access team data.
- Signed-in free user: can view dashboard, create sample actions, execute/undo sample actions, view audit trail, cannot connect webhook, export CSV, or manage team rules.
- Paying user: can create teams, assign members, connect webhook, override undo rules, export audit trail, access billing history.
- Team owner: can manage team settings, billing, webhook tokens, and rule overrides.
- Team member: can execute, undo, and view audit events for actions in their team.
- WorkOS: sign-in through shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under Albert Pass; no per-app WorkOS application, client ID, or API key.
- Session: WorkOS session controls dashboard access; webhook access uses team token stored in shared database.

## Billing
- Stripe: built into factory Laravel starter kit; this app uses its own Stripe products, prices, and webhook secret.

| Plan | Price | Features | Stripe behavior |
|---|---|---|---|
| Free demo | $0 | sample actions, dashboard, audit trail | no Stripe subscription required |
| Team pilot | $99/mo per team | full undo audit trail, webhook intake, CSV export, rule overrides, team members | Stripe subscription; webhook enables paid features |

- Subscribe: Stripe checkout creates subscription; Stripe webhook sets team plan to `paid_pilot`; paid features enabled immediately.
- Cancel: Stripe subscription canceled; webhook sets plan to `free_demo`; paid features disabled; existing audit data retained.
- Failed payment: Stripe retries; after grace period, webhook downgrades team to `free_demo`; dashboard shows billing alert.
- First paid test: AcmeOps pays $99/mo proposal for 30-day paid pilot of undo audit trail by Dec 15, 2026.

## Hosting
- Live URL: served live from iMac; URL set by env config, not hard-coded.
- Backend: Laravel app runs on iMac; shared Postgres on same iMac; app connects via env config.
- Database: shared iMac-hosted Postgres; app tables namespaced by `undo_ledger_`.
- Env config: `UNDO_LEDGER_URL`, `UNDO_LEDGER_DB_HOST`, `UNDO_LEDGER_DB_NAME`, `UNDO_LEDGER_DB_USER`, `UNDO_LEDGER_DB_PASSWORD`, `UNDO_LEDGER_STRIPE_*`, `UNDO_LEDGER_WORKOS_CALLBACK_URL`.
- WorkOS callback: app registers its own callback/redirect URL under shared Albert Pass WorkOS application.
- Stripe webhook: app registers its own Stripe webhook endpoint and secret.
- No hard-coded URLs: all app URLs and database connections come from env config.

## What the real build adds
- Real accounts: WorkOS sign-in creates user/team records in shared Postgres instead of static demo state.
- Real persistence: actions, effects, audit events, billing plans, webhook tokens, and rule overrides are stored server-side.
- Real workflow: Execute, Undo, Export, Delete, webhook intake, and billing actions call Laravel endpoints and update database.
- Real access control: team membership and Stripe plan status gate webhook, export, overrides, and billing history.
- Real auditability: append-only audit events record who executed, who undid, and why an action is blocked.
- Real billing: Stripe checkout, subscription status, cancellation, failed payment, and invoice links are wired to starter kit billing.

## API endpoints
| Route | Method | Auth | What it does |
|---|---|---|---|
| `/undo-ledger/actions` | POST | WorkOS session or webhook token | creates action record |
| `/undo-ledger/actions/{id}/execute` | POST | WorkOS session | marks action executed and writes effect |
| `/undo-ledger/actions/{id}/undo` | POST | WorkOS session | applies undo rule and writes audit event |
| `/undo-ledger/actions/{id}/delete` | DELETE | WorkOS session | deletes action and audit events |
| `/undo-ledger/audit` | GET | WorkOS session | returns filtered audit trail |
| `/undo-ledger/audit/export` | GET | paid WorkOS session | returns CSV audit trail |
| `/api/undo-ledger/actions` | POST | webhook token | accepts agent action proposals |
| `/undo-ledger/settings` | GET | WorkOS session | returns team settings |
| `/undo-ledger/settings` | PUT | team owner WorkOS session | updates team settings |

## Data flow
- User signs in through WorkOS; app links WorkOS user to team.
- Action created from dashboard or webhook stored in `undo_ledger_actions`.
- Execute changes status to executed and stores effect in `undo_ledger_action_effects`.
- Undo checks rule table or team override, updates status, writes audit event.
- Export reads audit events and returns CSV to paid teams.
- Billing webhook updates `undo_ledger_billing_plans` and gates paid features.

## Security
- WorkOS session required for dashboard, settings, and billing pages.
- Team membership checked before any action is created, executed, undone, deleted, or exported.
- Webhook requests require valid team token and are rate-limited.
- Stripe webhook secret is per app and stored in env config.
- Audit events are append-only and cannot be edited from UI.
- Undo actions are blocked for irreversible records and show reason.

## Testing
- Seed sample actions appear on dashboard after sign-in.
- Undoing reversible action removes effect and marks action undone.
- Undoing irreversible action is blocked and shows reason.
- Free users cannot export CSV or use webhook intake.
- Paid users can export CSV and use webhook intake.
- Stripe subscription enables paid features immediately.
- Stripe cancellation disables paid features and retains audit data.
- Failed payment downgrades team after grace period.

## Non-goals
- No live bank, inbox, or calendar integrations.
- No autonomous recovery.
- No multi-agent orchestration.
- No mobile app.
- No general agent platform.
- No static-only localStorage demo.

## Build checklist
- Create app from factory Laravel starter kit.
- Register app callback/redirect URL under Albert Pass WorkOS.
- Create Stripe products and prices for free demo and $99/mo team pilot.
- Run migrations for `undo_ledger_` tables in shared iMac Postgres database.
- Seed rule table and three sample actions.
- Set env config for URL, database, WorkOS callback, and Stripe.
- Deploy app live on iMac and verify live URL.

## Rules and seed data
The following rules ship as seed data and become app rule tables.

| Action | Intent | Target | Expected effect | Status | Reversible? | Undo behavior |
|---|---|---|---|---|---|---|
| Draft email reply | Reply to customer | customer@example.com | Send email | executed | Yes | Undo removes sent email from mock inbox and marks action undone |
| Schedule meeting | Add team sync | Team calendar | Add event | executed | Yes | Undo removes event from mock calendar and marks action undone |
| Move money | Pay vendor | $500 transfer | Transfer funds | executed | No | Undo blocked; app shows “irreversible: transfer already executed” |

Status keyword map:
- proposed = no effect applied yet
- executed = effect applied in app's action state
- reversible = Undo button enabled
- irreversible = Undo button disabled

## Monetization
- Buyer: AcmeOps platform team building agent workflows for cautious professionals.
- Price: $99/mo per team (proposal).
- What paying adds beyond free app: full undo audit trail, webhook action intake, CSV export, team rule overrides, billing history; static prototype only demonstrates rule with hardcoded samples.
- First paid test: AcmeOps pays $99/mo proposal for 30-day paid pilot of undo audit trail by Dec 15, 2026.

## Distribution
First channel: agent-builder community he already talks to; first named customer/community: AcmeOps platform team.

## Success check
A user can watch an agent take three actions, undo two reversible actions, and understand why one action cannot be undone. The app makes risk visible and control obvious within 60 seconds. Primary success: AcmeOps signs paid pilot for $99/mo proposal by Dec 15, 2026. Secondary usage: 10 local demo completions.

## Preproduction branding
Preproduction branding: UndoLedger
- Name: UndoLedger
- Logo/mark direction: closed ledger book with curved undo arrow stamped across it.
- Color palette: Ledger Ink #142133, Caution Amber #F2A654, Reversal Slate #3E5C76, Paper White #F6F7F9.
- Typography pairing: Inter for UI, IBM Plex Mono for action IDs and audit timestamps.
- Voice/tone: calm, precise, accountable; names action, effect, undo state, and reason.
- Brand application: applied through starter kit's theme config; no image files required.
