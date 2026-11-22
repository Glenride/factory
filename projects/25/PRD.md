# PRD — #25 Housing and a stable home base

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static page is not a real app. The viable real-app slice is an org-licensed Hearthline portal built on the factory Laravel starter kit with WorkOS auth, Stripe billing, and the shared iMac-hosted Postgres database.

Source thesis: "build for the housing and rootlessness problem (people can't afford to settle down, and the whole idea of a stable home base is up for grabs)"

Problem: Many people cannot afford to settle down. Housing is unstable, expensive, and fragmented. People move, rent, share, commute, or live in temporary arrangements. The result is rootlessness: no stable home base, no routine, no sense of belonging, and no practical way to build a life that feels anchored.

User: Maya, 28, a part-time retail worker in Cincinnati who rents a room in a shared house, moves every 6–8 months, and has no stable place to keep belongings, routines, or commitments. She cannot afford a lease, mortgage, or dedicated home base. She wants one small anchor that makes her life feel less scattered. Maya does not pay for the tool; the payer is the housing org serving her.

Monetization:
- Buyer: Cincinnati Housing Coalition, a named Cincinnati housing nonprofit serving renters and unstable-housing clients. The user does not pay. The payer is the org.
- Price: $1,000 one-time license per org.
- What paying adds beyond the free page: a branded Home Anchor page with the org’s resources, referral path, and a pilot report template for staff.
- First paid test: Cincinnati Housing Coalition pays $1,000 for a pilot with 20 clients by Dec 15, 2026.

Distribution: First channel: direct outreach to Cincinnati Housing Coalition; first named customer: Cincinnati Housing Coalition.

Core loop in 3 steps:
1. Capture the current housing reality. The user records where they live, how stable it feels, what is uncertain, and what they want to protect.
2. Choose one anchor. The user selects a small, concrete thing that can make life feel more settled: a routine, a place, a community connection, a storage system, a financial habit, or a personal home base.
3. Take the next action. The app uses stored rule tables to show one next action and records completion.

App pages:
- Landing: explains Hearthline, shows sample anchor, links to WorkOS sign-in, and links to org license checkout after sign-in.
- Sign-in: uses the shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its own callback/redirect URL under it.
- Org dashboard: staff sees client count, completed anchors, next actions, org resources, and billing status.
- Client home: client sees current housing situation, instability notes, desired stability, current anchor, next action, and completion status.
- Anchor workspace: client creates or edits an anchor, selects a keyword, saves it, and the app applies the rule table to generate the next action.
- Client list: staff creates client records, filters by completion status, and opens a client’s anchor workspace.
- Org resources: staff add, edit, and publish org resources and referral path; clients see them on their home page.
- Staff report: staff filter clients by completion status, export CSV, and generate pilot report summary.
- Settings/account: org admin edits org name, contact email, branding theme values, and staff/client access.
- Billing: Stripe checkout for Org License; Pilot Org is a $0 Stripe product; shows license status, payment history, and retry failed payment.
- Help page: explains the anchor method, rule table, and privacy expectations.
- Client onboarding: staff invites a client, sets display name, and sends a WorkOS sign-in link.
- Anchor history: staff and clients view past anchors, actions, and completion events.
- Org profile: staff manage org contact details, pilot limits, and resource links.
- Account settings: users update name, email, role, and notification preferences.

Data model:
| Table | Columns | Purpose |
|---|---|---|
| home_anchor_orgs | id, name, contact_email, license_status, stripe_customer_id, branding_theme_json, created_at, updated_at | Stores org identity, billing status, and theme values. |
| home_anchor_users | id, workos_user_id, org_id, role, name, email, created_at, updated_at | Maps WorkOS users to org roles. |
| home_anchor_clients | id, org_id, user_id, display_name, housing_situation, instability_notes, desired_stability, created_at, updated_at | Stores client housing context. |
| home_anchor_anchors | id, client_id, anchor_text, anchor_keyword, status, created_at, updated_at | Stores each client anchor. |
| home_anchor_actions | id, anchor_id, action_text, source_rule_id, created_at, updated_at | Stores generated next actions. |
| home_anchor_completion_events | id, anchor_id, completed_at, completed_by_user_id, note | Records completion events. |
| home_anchor_org_resources | id, org_id, title, description, url, referral_path, published_at, created_at, updated_at | Stores org resources and referral path. |
| home_anchor_rules | id, keyword, next_action, is_default, created_at, updated_at | Stores anchor-to-action rules. |
| home_anchor_seed_data | id, org_id, anchor_text, next_action, completed, created_at | Stores sample anchor data for first-run display. |
| home_anchor_invites | id, org_id, client_id, email, status, created_at, updated_at | Stores client invite records. |
| home_anchor_reports | id, org_id, report_name, generated_at, csv_path, created_at, updated_at | Stores generated report metadata. |
| home_anchor_billing_events | id, org_id, stripe_event_id, event_type, amount, status, created_at | Stores Stripe billing events. |
| home_anchor_theme_settings | id, org_id, app_name, logo_direction, palette_json, typography_json, voice_tone, updated_at | Stores org branding values. |
| home_anchor_pilot_limits | id, org_id, max_clients, paid_status, expires_at, created_at, updated_at | Enforces pilot limits. |

Shared database: all tables live in the shared iMac-hosted Postgres database, namespaced by app as home_anchor_*. The app connects via env config; disconnecting the app stops pointing at the shared database but does not delete the app or its code. There is no per-app database.

Browser-local data: only transient form drafts and UI state stay in the browser; durable anchors, actions, completions, org resources, rules, invites, reports, billing status, and theme settings are stored in the shared database.

Seed data ships on day one: the rule table below, the sample anchor dataset, and a default org resource set for Cincinnati Housing Coalition.

Rules and seed data:
| Anchor keyword typed by user | Next action shown in app |
|---|---|
| routine | Set one 10-minute daily reset at the same time. |
| place | Put one labeled bin in the room you use most. |
| community | Message one neighbor or group member this week. |
| storage | Pack one bag of essentials and keep it in one place. |
| financial | Move one small amount to a labeled savings jar or account. |

If no keyword matches, the app shows this default next action: “Put one labeled bin in your room and put one essential item in it.”

Progress display rule: the app stores the anchor, next action, and completion checkbox in the shared database. If no anchor exists, it shows the sample dataset: Your anchor: “Friday 7pm kitchen reset”; Next action: “Put one box of kitchen supplies in a labeled bin”; Completed: no.

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- A visitor can view the landing page and sample anchor but cannot create or save an anchor.
- A signed-in free org staff user can create client records, view pilot dashboards, and add org resources.
- A paying org staff user can unlock branded org resources, referral path, staff report export, and pilot report template.
- A signed-in client can create, edit, and complete their own anchor and next action.
- Org admins can invite staff and clients through WorkOS-linked accounts.
- Client accounts are scoped to the org that created them.
- Staff cannot edit another org’s clients, anchors, resources, or billing status.
- Role checks run on every page before data is shown.
- WorkOS session tokens are stored in the starter kit session layer, not in app tables.
- Client sign-in links are generated from invite records and expire after 7 days.
- Staff can deactivate a client account without deleting the client’s anchor history.

Billing:
- Stripe is built into the factory Laravel starter kit and reuses the Monetization buyer and price.
- Stripe stays per-app: this app uses its own Stripe products, prices, and webhook secret.
- Pilot Org: free plan tracked as a $0 Stripe product for up to 20 pilot clients, no export, no branded report.
- Org License: $1,000 one-time Stripe payment per org, unlocks unlimited staff, branded resources, referral path, CSV export, and pilot report template.
- On subscribe/payment: Stripe payment succeeds, org license_status becomes paid, paid features unlock, and billing page shows receipt.
- On cancel: there is no recurring subscription; if an org requests a refund, Stripe revokes paid status and paid features return to Pilot Org limits.
- On failed payment: Stripe webhook marks org unpaid, paid features remain locked, and staff can retry checkout from the billing page.
- Stripe webhooks update billing_events and license_status in the shared database.
- Billing page shows plan, payment status, last payment date, and retry link.
- Org admin can view invoice history from Stripe.
- Pilot Org limits are enforced by app queries, not by hiding buttons only.
- Paid features are checked server-side before report export or resource branding is rendered.
- Stripe customer IDs are stored in home_anchor_orgs and used for webhook matching.

Hosting:
- Each app gets a live URL per app.
- The factory Laravel starter kit runs live on the iMac.
- The shared database is on the same iMac-hosted Postgres instance.
- The app connects to the shared iMac Postgres database through env config.
- The app can be disconnected from the shared database without losing the app itself.
- WorkOS and Stripe credentials are configured through environment variables.
- Laravel migrations create the app tables in the shared database on first deploy.
- The app serves pages through Laravel routes and Blade templates.
- The shared database is the only durable store for app data.
- No hard-coded URLs are used; live URLs are env-driven.

Stack fit:
- The app is buildable on the factory Laravel starter kit.
- WorkOS auth is used for sign-in and role mapping.
- Stripe billing is used for Pilot Org and Org License.
- Laravel migrations create home_anchor_* tables in the shared Postgres database.
- Blade templates render pages; no external frontend framework is required.
- CSV export is generated server-side from Laravel queries.
- The shared iMac Postgres database is the only durable data store.
- The app does not require a static-page-only architecture.

Feature rules:
- Anchor keyword matching is case-insensitive.
- Anchor keyword values are stored in home_anchor_anchors.anchor_keyword.
- Rule matching checks exact keyword first, then default rule.
- Completion is stored as a completion event, not a boolean on the anchor.
- Client home shows the latest active anchor.
- Staff report counts clients with at least one completion event.
- Pilot Org blocks CSV export and branded resource display.
- Org License unlocks CSV export and branded resource display.
- Org resources are visible only to clients in the same org.
- Invite links are generated from home_anchor_invites.
- Billing status is checked before rendering paid features.
- Theme settings are loaded from home_anchor_theme_settings.
- Seed data is inserted only if the org has no anchors.
- Default rule is stored as is_default = true.
- Reports are generated from shared database records, not browser state.

End-to-end flows:
- Visitor opens landing, clicks sign-in, authenticates with WorkOS, and lands on org dashboard.
- Org admin clicks Billing, chooses Org License, pays $1,000 through Stripe, and sees paid status.
- Staff clicks Client list, creates a client, sends an invite, and the client signs in.
- Client opens Anchor workspace, enters anchor text and keyword, saves, and sees next action.
- Client clicks Complete, app stores completion event, and dashboard updates.
- Staff opens Staff report, filters completed clients, and exports CSV.
- Org admin edits Settings, changes branding theme, and the app applies it across pages.
- Failed Stripe payment leaves paid features locked and shows retry button.
- Refunded Org License returns paid features to Pilot Org limits.
- Shared database connection can be removed from env config without deleting app code.

No dead buttons:
- Landing sign-in button opens WorkOS sign-in.
- Landing license button opens Stripe checkout.
- Dashboard client count links to client list.
- Client home anchor button opens anchor workspace.
- Anchor save button stores anchor and generates action.
- Complete button stores completion event.
- Export CSV button generates report file.
- Billing retry button opens Stripe checkout.
- Settings save button updates theme settings.
- Invite send button creates invite record.

What the real build adds:
- Real WorkOS sign-in instead of a static page.
- Real Stripe billing instead of a proposal-only license.
- Real client records, anchors, actions, and completion events in the shared database.
- Real org resource management and staff reporting.
- Real rule tables that generate next actions from stored anchor keywords.
- Real pilot reporting and CSV export for the named buyer.
- Real branding applied through the starter kit theme config.
- Real role-based access for org staff, admins, and clients.
- Real billing status checks before unlocking paid features.
- Real seed data loaded from Laravel migrations or seeders.
- Real shared database persistence instead of browser-only storage.
- Real end-to-end flow from sign-in to anchor creation to completion to report export.
- Real support for the named buyer’s pilot with 20 clients.
- Real settings page for org branding and access.
- Real billing page for Stripe checkout and failed payment retry.
- Real invite flow for client onboarding.
- Real anchor history view for staff and clients.
- Real CSV export generated from shared database records.
- Real theme config applied to landing, dashboard, and client pages.
- Real pilot limit enforcement for free orgs.

Success check: Primary: Cincinnati Housing Coalition signs a pilot and pays $1,000 for a branded Hearthline portal by Dec 15, 2026. Secondary: one pilot user creates an anchor, sees the next action, and marks it completed; usage counts are secondary only.

Preproduction branding: Hearthline
- App name: Hearthline.
- Logo/mark direction: a simple house outline with a vertical anchor line through its center, suggesting a home base held steady.
- Color palette: Warm Brick #B35A34, Slate #2E3A44, Ochre #E4B363, Cream #F4F1E8.
- Typography pairing: Fraunces for headings, Inter for UI and body text.
- Voice/tone: plain, practical, and non-judgmental; it speaks like a caseworker helping someone make one small stable move.
- Brand application: the starter kit theme config uses these colors, fonts, and voice rules across landing, dashboard, client home, and billing pages.
- Distinct identity: Hearthline looks warm, grounded, and civic, not generic software.
- Buyer fit: the brand feels trustworthy for a housing nonprofit serving renters and unstable-housing clients.
- Visual rule: the anchor line appears in the mark, dashboard header, and completion badge.
- UI rule: headings use Fraunces, controls use Inter, and paid org pages use the org’s theme values from the shared database.
