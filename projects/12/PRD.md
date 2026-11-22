# PRD — #12 Spend controls for agents

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for agents that need to spend money (they're getting virtual cards and budgets, someone builds the spend controls, fraud protection, receipts)"

Open question:
- The thesis implies real virtual cards and payment processing.
- The decided stack cannot issue cards or move money.
- Viable real app: a spend-control ledger for agent spend requests, with budgets, rule-based decisions, receipts, fraud flags, and audit export.
- Card-issuing integration is out of scope for the first build.

## Stack
- Factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- Shared iMac-hosted Postgres database; app tables are namespaced `spendgate_`.
- Live URL: https://spendgate.app, served live from the iMac; app URL is env-driven.
- The app connects to the shared database via env config; disconnecting stops pointing at it without losing the app code.
- Stripe is per-app: SpendGate has its own Stripe products, prices, and webhook secret.
- No Cloudflare Pages, Workers/Functions, or D1.

## Scope
- In scope: team cards, spend requests, rule scoring, receipts, fraud flags, audit export, Stripe billing, WorkOS auth, API keys.
- Out of scope: real card issuing, bank connections, merchant payment processing, ML fraud detection, mobile app, multi-agent orchestration.

## Monetization
- Buyer: Techne agent platform team, specifically a platform team or finance admin running agents with virtual cards.
- Price: $99/mo per team for up to $10,000/mo in agent spend; $299/mo for up to $50,000/mo; $499/mo above $50,000/mo. Proposal, unverified.
- What paying adds beyond the free app: stored spend-control rules, receipts, fraud flags, audit export, and plan-based spend limits; real card controls via a card-issuing partner are a later integration, not the first build.
- First paid test: Techne agent platform team signs a $99/mo 30-day pilot for the spend-control app by Dec 31, 2026.

## Distribution
First channel: Gitcoin/Techne agent-builder community he already talks to. First named customer/community: Techne agent platform team / Gitcoin/Techne agent operators.

## Success check
Techne agent platform team signs a paid pilot for $99/mo by Dec 31, 2026. Secondary usage check: a user can submit three spend requests: one within budget and approved, one over budget and denied, one suspicious merchant and flagged. After each request, the app shows the decision, updated budget, receipt, and risk status.

## App pages
| Page | Purpose | Real controls |
|---|---|---|
| Landing | Explains SpendGate and routes users to sign in. | Sign in, View pricing, View sample rules. |
| Sample rules | Public rules and seed examples. | View scoring table, keyword map, categories, decision rule. |
| Sign-in | WorkOS authentication and team creation. | Sign in, Create team, Continue to dashboard. |
| Dashboard/home | Shows card status, budget, recent requests, and quick request form. | Submit request, View receipts, View fraud flags, Export audit CSV. |
| Spend request | Submits an agent spend request and applies rules. | Amount, merchant, merchant category, purpose, card, context; Submit, Clear form. |
| Transactions & receipts | Searchable transaction history and receipt records. | Filter by status/date/merchant, View receipt, Export CSV. |
| Fraud flags | Shows flagged requests and review status. | Filter by severity, Mark reviewed, Add note, Export flags. |
| Policies & rules | Edits scoring rules, keywords, and merchant categories. | Add rule, Edit rule, Delete rule, Enable/disable rule, Add keyword, Add category. |
| API keys | Lets platform teams submit requests programmatically. | Generate key, revoke key, copy key, view endpoint. |
| Settings/account | Manages team, card, limits, and account actions. | Rename team, Create card, Update budget, Set daily limit, Set max amount, Sign out. |
| Billing | Stripe subscription management. | Upgrade plan, Cancel subscription, Update payment method, View invoices. |

## End-to-end feature behavior
| Feature | Page | What happens when used |
|---|---|---|
| View pricing | Landing | Shows plan table and Stripe billing links. |
| View sample rules | Landing/Sample rules | Loads public rule tables from seed data. |
| Sign in | Landing/Sign-in | WorkOS creates a session and redirects to dashboard. |
| Create team | Sign-in | Creates a team row and seeds default rules, keywords, categories, and one card. |
| Continue to dashboard | Sign-in | Redirects to dashboard after team creation. |
| Submit request | Spend request | Validates fields, applies rules, stores request, updates card budget, creates receipt or flag, redirects to dashboard. |
| Clear form | Spend request | Resets form fields without saving data. |
| View receipt | Transactions/receipts | Opens stored receipt record with amount, merchant, purpose, decision, and issued date. |
| Export audit CSV | Dashboard/Transactions | Generates CSV from requests, receipts, flags, and audit events. |
| Filter transactions | Transactions/receipts | Queries shared database by status, date, merchant, or category. |
| Export CSV | Transactions/receipts | Generates CSV from filtered requests and receipts. |
| Filter flags | Fraud flags | Queries shared database by severity. |
| Mark reviewed | Fraud flags | Updates `reviewed` status and writes an audit event. |
| Add note | Fraud flags | Stores note on the flag and writes an audit event. |
| Export flags | Fraud flags | Generates CSV from flags and audit events. |
| Add rule | Policies/rules | Inserts rule row; future requests use it. |
| Edit rule | Policies/rules | Updates rule row; future requests use new score/action. |
| Delete rule | Policies/rules | Removes rule row; future requests ignore it. |
| Enable/disable rule | Policies/rules | Toggles rule row; engine skips disabled rules. |
| Add keyword | Policies/rules | Inserts keyword row; fraud scoring checks it. |
| Add category | Policies/rules | Inserts merchant category row; decision rule checks it. |
| Generate API key | API keys | Creates hashed key row and displays key for agent requests. |
| Revoke API key | API keys | Marks key revoked; future API requests fail. |
| Copy key | API keys | Copies the generated key to clipboard. |
| View endpoint | API keys | Shows the API endpoint and required header. |
| Rename team | Settings/account | Updates team name and writes audit event. |
| Create card | Settings/account | Inserts card row with budget, daily limit, and max amount. |
| Update budget | Settings/account | Updates remaining budget and writes audit event. |
| Set daily limit | Settings/account | Updates card daily limit used by scoring. |
| Set max amount | Settings/account | Updates max amount used by limiting decisions. |
| Upgrade plan | Billing | Stripe subscription changes plan, unlocks paid features, sets spend limit. |
| Cancel subscription | Billing | Stripe cancels subscription, app downgrades to Free, disables paid features. |
| Update payment method | Billing | Opens Stripe payment method portal. |
| View invoices | Billing | Shows Stripe invoice history for the team. |
| Sign out | Settings/account | Ends WorkOS session and returns to landing. |

## API behavior
- Endpoint: `POST /api/spend-requests` accepts JSON: amount, merchant, merchant_category, purpose, card_id, context.
- API key: generated in API keys page; requests must include `Authorization: Bearer <key>`.
- Response: decision, score, approved_amount, receipt_id, fraud_flag_id, remaining_budget.
- Invalid key: returns 401 and writes audit event.
- Over plan limit: returns 403 and writes audit event.

## Core loop
1. A signed-in team submits a spend request: amount, merchant, merchant category, purpose, card, and context.
2. The Laravel app reads rules from the shared database and calculates a score.
3. The app denies, limits, or approves the request, updates the card budget, stores a receipt, and creates a fraud flag if needed.
4. The dashboard and transaction pages show the result immediately.

## Rules and seed data
Scoring table:
| Condition | Score |
|---|---:|
| amount > remaining budget | +100 |
| amount > daily limit ($200) | +60 |
| merchant category in denied list | +80 |
| merchant name contains fraud keyword | +40 |
| amount > 50% of remaining budget | +20 |
| merchant category in allowed list and amount <= remaining budget | 0 |

Keyword map:
- Fraud keywords: gift, crypto, casino, lottery, wire, cash, prepaid, offshore, unknown, adult, gambling.
- Allowed merchant categories: software, cloud, office supplies, travel, hardware.
- Denied merchant categories: gambling, crypto, gift cards, wire transfer, cash, prepaid cards, adult.

Decision rule:
- If amount > remaining budget: deny.
- If score >= 80: deny and flag.
- If score >= 40: limit to min(remaining budget, daily limit, max amount $100).
- If score < 40: approve.

Seed data shipped on day one:
| Seed item | Data |
|---|---|
| Default card | `AGENT-001`, monthly budget $500, remaining $500, daily limit $200, max amount $100 |
| Default rules | Scoring table above, stored as `spendgate_rules` rows |
| Default keywords | Fraud keywords above, stored as `spendgate_keywords` rows |
| Default categories | Allowed and denied categories above, stored as `spendgate_merchant_categories` rows |
| Sample request 1 | `GitHub Copilot`, category `software`, amount $50, purpose `agent tooling`, score 0, decision approve, receipt shown, remaining budget $450 |
| Sample request 2 | `AWS`, category `cloud`, amount $250, purpose `agent compute`, score 60, decision limit to $100, receipt shown, remaining budget $400 |
| Sample request 3 | `GiftCardShop`, category `gift cards`, amount $100, purpose `misc`, score 120, decision deny and flag, fraud keyword hit: `gift`, remaining budget unchanged |

## Data model
All app tables live in the shared iMac-hosted Postgres database as Laravel migrations, namespaced by app. There is no per-app database. The app connects to the shared database via env config; disconnecting stops pointing at it without losing the app code. The browser stores only the WorkOS session cookie and transient UI filters; all product data is stored in the shared database.

| Table | Columns | Stores |
|---|---|---|
| `spendgate_teams` | id, name, plan, billing_status, created_at | Team identity and Stripe plan status |
| `spendgate_cards` | id, team_id, card_id, name, monthly_budget, remaining_budget, daily_limit, max_amount, status, created_at | Virtual card ledger and budget state |
| `spendgate_requests` | id, team_id, card_id, amount, merchant, merchant_category, purpose, context, decision, score, approved_amount, status, created_at | Spend requests and rule decisions |
| `spendgate_receipts` | id, request_id, receipt_number, amount, merchant, purpose, decision, issued_at | Receipt records for approved or limited requests |
| `spendgate_fraud_flags` | id, request_id, reason, severity, reviewed, note, created_at | Fraud flags, review status, and notes |
| `spendgate_rules` | id, team_id, condition_type, condition_value, score, action, enabled | Scoring rules and decision actions |
| `spendgate_keywords` | id, team_id, keyword, type, enabled | Fraud, allowed, and denied keyword lists |
| `spendgate_merchant_categories` | id, team_id, name, status, enabled | Merchant category allow/deny lists |
| `spendgate_api_keys` | id, team_id, key_hash, created_at, revoked_at | API access for agent spend requests |
| `spendgate_audit_events` | id, team_id, actor, action, request_id, created_at | Audit trail for requests, rule changes, and billing events |
| `spendgate_plan_limits` | id, plan_name, monthly_limit, created_at | Stripe plan spend limits |

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride — one WorkOS application for all factory apps).
- SpendGate registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing, pricing, and public sample rules.
- Signed-in free user: can create a team, create one card, submit up to 10 spend requests per month, view receipts, and view rules.
- Paying user: can submit unlimited requests within plan spend limits, edit rules, export audit CSV, and manage billing.

## Billing
- Stripe is the billing provider, built into the factory Laravel starter kit.
- SpendGate uses its own Stripe products, prices, and webhook secret.
- Plans: Free, $99/mo, $299/mo, $499/mo, matching the Monetization section.
- On subscribe: Stripe creates a subscription, the app updates `spendgate_teams.plan` and `billing_status`, unlocks paid features, and sets the plan spend limit.
- On cancel: Stripe cancels the subscription, the app downgrades the team to Free, disables paid features, and retains existing data.
- On failed payment: Stripe retries according to its billing settings; the app marks billing as unpaid after the grace period and disables paid features.

## Hosting
- SpendGate runs live on the iMac using the factory Laravel starter kit.
- The shared Postgres database is on the same iMac.
- Live URL: https://spendgate.app, configured through `APP_URL` env config; no hard-coded URLs in app code.
- The app connects to the shared database through env config; if disconnected, the app remains intact but stops reading/writing app data.

## What the real build adds
- WorkOS sign-in and team creation instead of a static page.
- Stripe billing and plan limits instead of a mock pricing table.
- Shared Postgres persistence for cards, requests, receipts, flags, rules, and audit events.
- A rule engine that calculates scores and decisions server-side.
- Receipt records and CSV export instead of browser-only localStorage.
- Team settings, card management, fraud review workflows, and API keys.

## Acceptance criteria
- A new team can sign in, create a card, submit a request, and see a receipt.
- A request over budget is denied and does not change remaining budget.
- A denied category request is denied and flagged.
- A limited request updates remaining budget to the limited amount.
- CSV export contains requests, receipts, flags, and audit events.
- Stripe subscription changes plan and unlocks paid features.
- Canceling subscription downgrades to Free and disables paid features.

## Preproduction branding: SpendGate
- App name: SpendGate.
- Logo/mark direction: A gate-shaped shield with two vertical bars, a horizontal ledger line, and a small checkmark inside the gate.
- Color palette: Ink Navy `#101828`, Signal Amber `#F2A654`, Receipt Paper `#F7F4E8`, Gate Green `#2E7D32`, Alert Red `#D64550`.
- Typography pairing: IBM Plex Sans for UI text, IBM Plex Mono for amounts, card IDs, and receipts.
- Voice/tone: Precise, calm, and audit-ready; it speaks like a finance controller, not a hype agent.
- Brand application: brand values are applied through the starter kit’s theme config.
