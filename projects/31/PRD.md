# PRD — #31 Infinite creative testing

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Round 2 fix Nov 21, 2026 from review: [round2-gaps-2026-11-21.md](reviews/round2-gaps-2026-11-21.md).

Open question: Full automated Meta API pipeline is not buildable on the decided stack without external integrations; the viable real-app slice is manual ad-account import plus rule-based brief pack generation.

Buildable slice:
- Laravel app from the factory Laravel starter kit.
- WorkOS Albert Pass auth.
- Stripe billing.
- Shared iMac Postgres database.
- CSV import, rule engine, brief packs, exports, and plan limits.

Not buildable in this PRD:
- Live Meta API ad-account access.
- Automated ad launching.
- AI video generation.
- Attribution dashboards.

Source thesis: "build for infinite creative testing. Some brands are lighting money on fire on Meta because their ads die in 10 days. Build an automated pipeline that pumps out 100 fresh UGC and static ad variations a week based on what's actually converting in their ad account."

App: AdLoop — a Laravel app built from the factory Laravel starter kit, with WorkOS auth, Stripe billing, shared iMac Postgres, and app-specific tables namespaced as `app_31_*`.

Monetization:
- Buyer: Reynard's for the pilot, then a DTC/e-commerce brand owner running Meta ads for a physical product whose ads stop converting after 7–10 days.
- Price: proposals from the M4 deep dive: $0 proof-only pilot; $500/week starter for 20 variations; $1,500/week full for 100 variations; or $2,520 flat for a 4-week sprint.
- What paying adds beyond the free page: hand-run variation briefs, case-study packaging, render-path labeling, and a repeatable creative-testing workflow outside the static page.
- First paid test: Reynard's signs a $0 proof-only pilot by Day 7; then one external brand named in the case study pays $500/week for 20 hand-run variation briefs by Day 14.

Success check:
- Reynard's signs a $0 proof-only pilot by Day 7.
- One external brand named in the case study pays $500/week for 20 hand-run variation briefs by Day 14.
- Usage counts are secondary only.

Distribution: First channel: Reynard's pilot case study

Core flow:
- User signs in with Albert Pass WorkOS.
- User imports ad creatives or uses seeded winners.
- User selects a product and a winning creative.
- App applies rules to generate a brief pack.
- User exports CSV/JSON.
- Stripe unlocks 20 or 100 variations.
- Case study pack records pilot facts and render path.

App pages:
| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Shows the offer, pricing, seeded sample brief, and entry points. | "Sign in" opens Albert Pass WorkOS; "View plans" scrolls to pricing; "Start pilot" creates a free pilot pack after sign-in. |
| Sign-in | Shared Albert Pass WorkOS sign-in. | User signs in, callback URL is registered under Albert Pass, app creates/updates `app_31_users`, redirects to dashboard. |
| Dashboard/home | Shows plan, weekly target, recent brief packs, and quick actions. | Buttons open Brief builder, Import ad data, Brief packs, Billing, Settings; each action loads saved `app_31_*` data. |
| Ad account import | Lets user import or paste ad-account creatives. | CSV upload or paste rows are parsed, validated, saved to `app_31_ad_creatives`, shown in a table; "Save" persists, "Clear" removes draft rows. |
| Brief builder | Selects product and winner, then generates briefs. | Product and winner come from saved tables; "Generate" applies variation rules, creates `app_31_brief_packs` and `app_31_briefs`, preview grid renders 5/20/100 rows. |
| Brief packs | Lists saved packs and exports. | Each pack opens a detail page; "Export CSV" and "Export JSON" write files from `app_31_briefs` and record `app_31_exports`; "Delete" removes pack and briefs. |
| Weekly pipeline | Shows current week’s target and generated packs. | "Generate weekly pack" creates a pack with `target_count` from plan; status updates to generated, exported, or archived. |
| Case study pack | Packages pilot briefs for Reynard’s case study. | "Create case study" saves selected pack, render path, and pilot facts to `app_31_case_studies`; export button downloads the pack. |
| Export preview | Shows CSV/JSON before download. | "Preview" renders rows from `app_31_briefs`; "Download" writes the file and records `app_31_exports`. |
| Rule library | Shows and edits the explicit rules used by the generator. | Tables load from `app_31_rules`, `app_31_keyword_maps`, `app_31_body_maps`, `app_31_cta_maps`, `app_31_variation_rules`; edits save and affect future generated packs. |
| Settings/account | Shows account, plan, export settings, and connection status. | User can change weekly target, export format, timezone; "Disconnect from shared database" clears env DB pointer for the app without deleting app code or local files. |
| Billing | Stripe subscription and invoices. | Stripe checkout creates subscription; webhook updates plan; cancel, retry payment, and invoice links are real Stripe actions. |

Data model:
- All app tables live in the shared iMac-hosted Postgres database, namespaced by app as `app_31_*`.
- The app connects to the shared database via env config; disconnecting means the app stops pointing at it, but the app itself is not lost.
- Browser stores only transient UI state such as selected filters and draft import rows; source of truth is the shared database.
- Seed data ships on day one: 5 competitor winners, 5 variation rules, keyword/body/CTA maps, and the default Reynard’s product.
- The factory Laravel starter kit handles the shared database connection and WorkOS callback flow.

| Table | Columns | Stores |
|---|---|---|
| app_31_users | id, workos_user_id, email, name, plan, stripe_customer_id, stripe_subscription_id, created_at, updated_at | Auth identity and billing state. |
| app_31_products | id, user_id, name, price, status, created_at | Products available for brief packs. |
| app_31_ad_accounts | id, user_id, account_name, source, imported_at, status | Imported ad-account context. |
| app_31_ad_creatives | id, ad_account_id, user_id, winner_id, product_angle, hook, body, cta, format, active_days, source_rule, created_at | Imported or seeded winning creatives. |
| app_31_brief_packs | id, user_id, product_id, winner_id, week_start, target_count, status, created_at | Weekly creative-testing pack metadata. |
| app_31_briefs | id, pack_id, variation_number, hook, body, cta, format, preview_label, created_at | Generated brief rows. |
| app_31_exports | id, pack_id, user_id, format, file_name, created_at | Export history. |
| app_31_rules | id, rule_type, key, value, created_at | Winner selection and default rules. |
| app_31_variation_rules | id, variation_number, hook_rule, body_rule, cta_rule, preview_label | Variation generation logic. |
| app_31_keyword_maps | id, hook_type, phrase, created_at | Allowed hook phrases. |
| app_31_body_maps | id, body_type, phrase, created_at | Allowed body phrases. |
| app_31_cta_maps | id, cta_type, phrase, created_at | Allowed CTA phrases. |
| app_31_plan_limits | id, plan, max_variations, max_ad_accounts, max_weekly_packs, created_at | Stripe plan entitlements. |
| app_31_pilot_signups | id, user_id, brand_name, price, status, signed_at | Pilot agreements and first paid test. |
| app_31_case_studies | id, pack_id, brand_name, render_path, pilot_status, created_at | Case-study packaging and render-path labels. |
| app_31_render_paths | id, path_name, status, verified_at | Honest render-path labels for M4, Motion Bot, vidbot. |

Explicit rules and seed data:

Hardcoded competitor-winner dataset:
| Winner ID | Product angle | Hook | Body | CTA | Format | Source rule |
|---|---|---|---|---|---|---|
| W1 | 30-day reset | "I tried this for 30 days" | "Before/after" | "Start today" | Static image | Sourced from Meta Ad Library / TikTok Creative Center, 60+ days active |
| W2 | Bundle reset | "Stop guessing" | "30-day checklist" | "Get the reset" | Carousel | Sourced from Meta Ad Library / TikTok Creative Center, 60+ days active |
| W3 | Morning routine reset | "This changed my mornings" | "5-minute routine" | "Try it" | UGC-style | Sourced from Meta Ad Library / TikTok Creative Center, 60+ days active |
| W4 | Work-life reset | "I was stuck" | "30-day plan" | "Join" | Static image | Sourced from Meta Ad Library / TikTok Creative Center, 60+ days active |
| W5 | Purpose reset | "Most people miss this" | "3 questions" | "Start" | Carousel | Sourced from Meta Ad Library / TikTok Creative Center, 60+ days active |

Winner selection rule:
| Rule | Explicit behavior |
|---|---|
| Default winner | W1: "I tried this for 30 days" |
| If user selects another winner | The app uses that row exactly as written |
| No live scoring | The app does not calculate live ad performance |
| No ad-account access | The app does not connect to Meta, TikTok, or any ad account |

Variation rule:
| Variation | Hook rule | Body rule | CTA rule | Preview label |
|---|---|---|---|---|
| 1 | Keep selected hook | Use "checklist" body | "Start today" | Checklist reset |
| 2 | Replace hook with curiosity hook | Keep selected body | "Try it" | Curiosity reset |
| 3 | Keep selected hook | Use "routine" body | "Join" | Routine reset |
| 4 | Replace hook with identity hook | Use "plan" body | "Get the reset" | Plan reset |
| 5 | Replace hook with simplicity hook | Use "questions" body | "Start" | Question reset |

Keyword map:
| Hook type | Allowed hook phrases |
|---|---|
| Transformation | "I tried this for 30 days", "Before/after", "This changed my mornings" |
| Curiosity | "Most people miss this", "Stop guessing", "This is the missing step" |
| Identity | "I was stuck", "I wanted a reset", "I needed a simple plan" |
| Simplicity | "30-day checklist", "5-minute routine", "3 questions" |
| Habit | "Daily reset", "Morning routine", "30-day challenge" |

Body map:
| Body type | Allowed body phrases |
|---|---|
| Before/after | "Before/after", "What changed", "What it looked like after 30 days" |
| Checklist | "30-day checklist", "Daily steps", "Reset checklist" |
| Routine | "5-minute routine", "Daily reset", "Morning reset" |
| Plan | "30-day plan", "Reset plan", "Step-by-step reset" |
| Questions | "3 questions", "Ask yourself", "Find the missing step" |

CTA map:
| CTA type | Allowed CTA phrases |
|---|---|
| Direct | "Start today", "Get the reset", "Try it", "Join", "Start" |
| Low friction | "See the reset", "Get the checklist", "Try the 30-day reset" |

Sample output for default winner W1:
| Variation | Hook | Body | CTA |
|---|---|---|---|
| 1 | "I tried this for 30 days" | "30-day checklist" | "Start today" |
| 2 | "Most people miss this" | "Before/after" | "Try it" |
| 3 | "I tried this for 30 days" | "5-minute routine" | "Join" |
| 4 | "I was stuck" | "30-day plan" | "Get the reset" |
| 5 | "Stop guessing" | "3 questions" | "Start" |

M4 and Reynard’s pilot facts:
- M4 is not live yet. No variation on this page is an M4 render. The pilot runs by hand / Motion Bot / vidbot until M4 Phase 1 is verified live. The case study must label the render path honestly.
- Hero product: Reynard’s 30-Day Ruck Reset, $19.
- Bundle: draft until flipped and tested.
- Pilot: organic only, $0 ad spend.
- Winner source: competitor ad running 60+ days, never "Reynard’s best converting ad" because Reynard’s has zero paid orders and no ad account history.

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing, pricing, and seeded sample brief.
- Signed-in free user: can create one product, import up to 5 creatives, generate 5 briefs, export CSV/JSON, and save one pack.
- Paying user: can manage multiple ad accounts, generate 20 or 100 variations, save weekly packs, edit rules, and download exports.
- WorkOS callback URL is stored in env config and registered under Albert Pass.
- The app does not store WorkOS client ID or API key.

Billing:
- Stripe billing is built into the factory Laravel starter kit and uses this app’s Stripe products and prices.
- Stripe webhook secret is per app and stored in env config.
- Plans: Free proof-only pilot, Starter $500/week for 20 variations, Full $1,500/week for 100 variations, Sprint $2,520 flat for a 4-week sprint.
- Free proof-only pilot is a Stripe customer record with a pilot flag; no charge is created until the first paid plan is subscribed.
- On subscribe: Stripe webhook sets plan, unlocks limits, and creates `app_31_users` billing state.
- On cancel: subscription ends, limits drop to free, saved packs remain viewable/exportable.
- On failed payment: Stripe retries, app shows billing page, and after grace period the account downgrades to free.
- On plan change: Stripe webhook updates `app_31_plan_limits` and regenerates allowed variation counts.

Hosting:
- The app runs live on the iMac with a live URL per app.
- The shared Postgres database is on the same iMac and is reached through env config.
- URLs are env-driven; no hard-coded app URLs.
- The factory Laravel starter kit handles the shared database connection and WorkOS callback flow.
- Disconnecting the app from the shared database is an env change, not deletion of the app.

What the real build adds:
- Replaces the static prototype with a Laravel app built from the factory Laravel starter kit.
- Adds WorkOS Albert Pass sign-in, Stripe billing, shared Postgres persistence, ad-account import, brief generation, saved packs, exports, and plan limits.
- Adds rule editing, weekly pack generation, case-study packaging, render-path labeling, and export history.
- Keeps the static page as design reference only, not the product.
- Removes localStorage-only persistence as the source of truth.

Preproduction branding: AdLoop
- App name: AdLoop.
- Logo/mark direction: a circular arrow with a spark inside, representing repeated creative testing and ad burn rate.
- Color palette: Ember #FF6B35, Charcoal #1F2937, Paper #F6F3EE, Signal #2E8B57.
- Typography pairing: Space Grotesk for headings, IBM Plex Mono for data tables and exports.
- Voice/tone: direct, urgent, operator-to-operator; it talks like a creative-testing manager, not a marketing brochure.
- Brand values: burn rate, loop, operator, practicality.
