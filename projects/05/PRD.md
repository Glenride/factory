# PRD — #05 One trusted source

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: full live fact-checking is not buildable in this stack; the viable real-app slice is a curated trust ledger with WorkOS sign-in, Stripe billing, and manually created weekly verdict briefs.

Source thesis: "build for the death of "everyone agrees" (you can find a chart or a podcast clip to prove any point now, people are starving for one source they actually trust)"

Problem: The death of “everyone agrees” is caused by collapsed shared trust, not lack of information. Users need one place to see strongest for/against evidence, source trust, verdict, confidence, strength meter, and next question.
User: Maya, 38, independent newsletter writer in Austin who needs trusted verdicts before publishing contested claims.
Core loop:
- User searches a claim.
- App filters curated claims using keyword map and rules.
- App shows evidence cards, scores, verdict, confidence, strength meter, and next best question.

## App pages
Every button and field does something real: no stubs, no placeholders, no dead buttons. Scope is multi-page, not a single-page prototype.
| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Public claims, pricing, WorkOS sign-in. | Sign-in button redirects to shared Albert Pass WorkOS; pricing button opens Billing; public claims list reads from `trust_anchor_claims`. |
| Sign-in | WorkOS authentication. | WorkOS callback creates/updates `trust_anchor_users`; session redirects to Dashboard. |
| Dashboard/home | Saved claims, recent verdicts, claim search, brief request. | Search box filters claims; Save writes `trust_anchor_saved_claims`; Submit brief request writes `trust_anchor_brief_requests`; recent verdicts reads published briefs. |
| Claim search | Search claims by keyword. | Input matches `trust_anchor_keyword_map`; results show claim cards with verdict/confidence; no match shows default claim. |
| Claim detail | Full verdict for one claim. | Loads claim and evidence; computes scores from rules; shows for/against cards, trust scores, evidence strength, verdict, confidence, strength meter, next question; Save button stores user claim. |
| Briefs | Paid brief archive and pending requests. | Paid users see published briefs; pending requests show status; brief view loads `trust_anchor_briefs` and `trust_anchor_brief_evidence`. |
| Brief queue (staff) | View pending brief requests. | Staff sees `trust_anchor_brief_requests` with status; selecting a request opens Brief editor. |
| Brief editor (staff) | Create/publish weekly verdict briefs. | Staff selects claim, adds evidence rows, sets verdict, publishes; app updates brief status and shows it to paid users. |
| Settings/account | Profile, saved claims, subscription status. | Shows WorkOS email, saved claims list, plan status, billing link, and CSV export of saved claims; disconnecting shared DB stops app pointing at DB but app code remains. |
| Billing | Stripe plans, subscribe, cancel, payment status. | Subscribe creates Stripe subscription; webhook updates `trust_anchor_users.plan`; cancel sets plan to free; failed payment retries then downgrades. |

## Data model
All tables are Laravel migrations in the shared iMac-hosted Postgres database, namespaced `trust_anchor_*`. There is no per-app database. The app connects via env config; disconnecting means the app stops pointing at the shared database, but the app itself is not lost.
| Table | Columns | Purpose |
|---|---|---|
| `trust_anchor_users` | `id`, `workos_id`, `email`, `name`, `plan`, `admin`, `created_at`, `updated_at` | App-side user identity and plan status. |
| `trust_anchor_claims` | `id`, `title`, `summary`, `default_flag`, `created_at`, `updated_at` | Curated claims and default claim. |
| `trust_anchor_keyword_map` | `id`, `keyword`, `claim_id` | Maps typed keywords to claims. |
| `trust_anchor_evidence` | `id`, `claim_id`, `side`, `source_type`, `trust_score`, `evidence_type`, `strength_score`, `text`, `source_name`, `created_at`, `updated_at` | For/against evidence cards. |
| `trust_anchor_source_trust_rules` | `id`, `source_type`, `trust_score` | Source trust scoring. |
| `trust_anchor_evidence_strength_rules` | `id`, `evidence_type`, `strength_score` | Evidence strength scoring. |
| `trust_anchor_verdict_rules` | `id`, `condition`, `verdict_label` | Verdict logic. |
| `trust_anchor_confidence_rules` | `id`, `verdict_label`, `confidence_label` | Confidence labels. |
| `trust_anchor_strength_rules` | `id`, `score_range`, `strength_label` | Claim strength meter. |
| `trust_anchor_next_question_rules` | `id`, `verdict_label`, `question` | Next best question. |
| `trust_anchor_saved_claims` | `id`, `user_id`, `claim_id`, `created_at` | User-saved claims. |
| `trust_anchor_claim_views` | `id`, `user_id`, `claim_id`, `viewed_at` | Secondary usage counts. |
| `trust_anchor_brief_requests` | `id`, `user_id`, `claim_id`, `status`, `created_at`, `updated_at` | Paid weekly brief requests. |
| `trust_anchor_briefs` | `id`, `claim_id`, `title`, `body`, `verdict_label`, `confidence_label`, `status`, `published_at`, `created_at`, `updated_at` | Staff-created verdict briefs. |
| `trust_anchor_brief_evidence` | `id`, `brief_id`, `side`, `source_type`, `trust_score`, `evidence_type`, `strength_score`, `text`, `source_name` | Evidence inside briefs. |
| `trust_anchor_user_settings` | `id`, `user_id`, `last_claim_id`, `default_view`, `created_at`, `updated_at` | UI preferences and last viewed claim. |
| `trust_anchor_usage_events` | `id`, `user_id`, `claim_id`, `event_type`, `created_at` | Claims viewed, saved, and brief clicks. |
Seed data ships on day one: the five sample claims, keyword map, source trust rules, evidence strength rules, verdict rules, confidence rules, strength rules, and next-question rules from the PRD.
Local browser stores only UI state such as last viewed claim and filter state; claim, evidence, briefs, saved claims, and billing status live in the shared database.

## Auth
Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), the one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
| Role | Can do |
|---|---|
| Visitor | View public claims, rules, pricing, and sample verdicts; cannot save claims, submit brief requests, or view paid briefs. |
| Free signed-in user | Save claims, view saved claims, view claim detail, view own brief request status, and use billing page. |
| Paying user | Submit a claim for the weekly brief, view paid brief archive, view published brief evidence, and manage subscription. |
| Staff/admin | Create, edit, and publish briefs; mark brief requests complete; view usage counts. |

## Billing
Stripe billing is built into the factory Laravel starter kit. Stripe stays per-app with its own Stripe products, prices, and webhook secret. Buyer: Maya. Price: $5/mo.
| Plan | Price | What it unlocks | Stripe behavior |
|---|---|---|---|
| Free | $0 | Public claims, claim detail, saved claims, brief request status. | No Stripe subscription required. |
| Anchorline Pro | $5/mo | Weekly verdict brief on a claim the buyer picks, paid brief archive, brief evidence view. | Stripe subscription created; webhook sets `plan = pro`; cancel sets `plan = free`; failed payment retries, then downgrades to free. |
| Stripe events | n/a | Subscribe, cancel, failed payment, webhook sync. | Starter kit Stripe webhook updates `trust_anchor_users.plan` and app access rules. |

## Hosting
- One live URL per app, served live from the iMac.
- The built Anchorline app runs live on the iMac.
- The shared Postgres database is on the same iMac and is namespaced by app.
- Env-driven config points the app to the shared database; no hard-coded URLs are used.
- Disconnecting the app from the shared database stops the app pointing at it; the app code remains intact.

## What the real build adds
- Laravel app pages backed by shared Postgres tables, not a static HTML page.
- WorkOS sign-in through the shared Albert Pass application and role-based access.
- Stripe subscription billing with subscribe, cancel, and failed-payment handling.
- Saved claims, claim views, brief requests, and brief archive stored in the shared database.
- Staff brief editor for manually created weekly verdict briefs.
- Rule tables and seed data that implement the scoring rules in the PRD.
- Shared database namespacing and env-config connection; disconnecting stops pointing at the shared DB without losing the app.
- Claim search filters the database using `trust_anchor_keyword_map`.
- Brief editor validates evidence against source trust and evidence strength rules.
- Settings/account exports saved claims as CSV from the shared database.

## Monetization
- Buyer: Maya, 38, independent newsletter writer in Austin who needs trusted verdicts before publishing contested claims.
- Price: $5/mo proposal, unverified.
- What paying adds beyond the free page: a manually delivered weekly verdict brief on a claim the buyer picks, plus an archive of past verdicts.
- First paid test: Maya and four Den readers pay $5 each for the first weekly verdict brief by Dec 5, 2026.

## Distribution
First channel: the Den and his X/Threads; first named customer/community: Maya and the Den.

## Success check
Maya pays $5 for the weekly verdict brief and can state the verdict and the strongest counter-evidence for one claim. Secondary usage counts: number of claims viewed, saved claims, and clicks are secondary signals only.

## Rules and seed data
Keyword map for the claim input:
| Keyword(s) typed by user | Sample claim shown |
|---|---|
| remote work, productivity, office | Remote work increases productivity. |
| coffee, heart, health | Coffee causes heart disease. |
| AI, chatbot, customer service | AI chatbots reduce customer service quality. |
| lobster, fishing, sustainability | Lobster fishing is sustainable. |
| vaccine, autism, health | Vaccines cause autism. |
| no match | Remote work increases productivity. |

Hardcoded sample dataset:
| Claim | For evidence card | Against evidence card | For score | Against score | Verdict label | What would change my mind |
|---|---|---|---:|---:|---|---|
| Remote work increases productivity. | Stanford call-center study: productivity rose 13%. Source trust: peer-reviewed study, trust 5. Evidence strength: direct primary source, +2. | Microsoft collaboration study: collaboration quality declined. Source trust: major news outlet with named experts, trust 3. Evidence strength: named expert quote, +1. | 2 | 1 | supported | A larger study showing remote work lowers output for knowledge workers with no in-person collaboration. |
| Coffee causes heart disease. | 2023 meta-analysis: high coffee consumption associated with higher risk. Source trust: peer-reviewed study, trust 5. Evidence strength: direct primary source, +2. | 2024 Harvard review: moderate coffee consumption neutral or beneficial. Source trust: peer-reviewed study, trust 5. Evidence strength: direct primary source, +2. | 2 | 2 | contested | A randomized controlled trial with 10,000+ participants showing coffee increases heart disease risk. |
| AI chatbots reduce customer service quality. | 2024 customer survey: 31% said chatbots worsened experience. Source trust: major news outlet with named experts, trust 3. Evidence strength: named expert quote, +1. | 2023 vendor case study: resolution time improved 20%. Source trust: vendor case study, trust 2. Evidence strength: vendor case study, +1. | 1 | 1 | unknown | A primary-source customer satisfaction study comparing AI chatbots to human support. |
| Lobster fishing is sustainable. | 2024 state fishery report: lobster stocks stable. Source trust: government agency, trust 4. Evidence strength: direct primary source, +2. | 2023 independent fisherman podcast: catches declined in some areas. Source trust: podcast clip, trust 2. Evidence strength: anecdote, +0. | 2 | 0 | supported | A peer-reviewed study showing multi-year lobster stock decline across the same region. |
| Vaccines cause autism. | 2023 viral post: anecdotal claim from anonymous parent. Source trust: anonymous viral post, trust 1. Evidence strength: anecdote, +0. | 2024 CDC/WHO review: no link found. Source trust: government agency, trust 4. Evidence strength: direct primary source, +2. | 0 | 2 | weak | A peer-reviewed study with a large sample showing a causal link between vaccines and autism. |

Source trust score rule:
| Source type | Trust score |
|---|---:|
| Peer-reviewed study | 5 |
| Government agency | 4 |
| Major news outlet with named experts | 3 |
| Vendor case study | 2 |
| Podcast clip | 2 |
| Anonymous viral post | 1 |

Evidence strength rule:
| Evidence type | Strength score |
|---|---:|
| Direct primary source | +2 |
| Named expert quote | +1 |
| Anecdote | 0 |
| Missing source | -1 |

Verdict scoring rule:
| Condition | Verdict label |
|---|---|
| For score >= 3 and Against score <= 1 | supported |
| For score >= 2 and Against score >= 2 | contested |
| For score <= 1 and Against score >= 2 | weak |
| For score < 2 and Against score < 2 | unknown |

Confidence label rule:
| Verdict label | Confidence label |
|---|---|
| supported | High confidence |
| contested | Medium confidence |
| weak | Low confidence |
| unknown | No confidence |

Claim strength meter rule:
| For score + Against score | Claim strength meter |
|---:|---|
| 0–2 | weak |
| 3–4 | moderate |
| 5+ | strong |

Next best question rule:
| Verdict label | Next best question to ask |
|---|---|
| supported | What population, time period, and sample size does the strongest study cover? |
| contested | Which study has the larger sample, primary data, and fewer conflicts of interest? |
| weak | Is there a primary source behind the claim, or only anecdote and repetition? |
| unknown | What primary data would make this claim testable? |

## Out of scope
- Full search engine.
- Social feed.
- Recommendation algorithm.
- Live news crawling.
- Complex fact-checking workflow.
- Mobile app.
- Broad topic coverage.

## Preproduction branding: Anchorline
- App name: Anchorline.
- Logo/mark direction: A single vertical anchor line with a horizontal ledger bar; the amber dot marks the verdict. No icon library, no generic shield.
- Color palette: Ink #14233B, Parchment #F4F1E8, Signal Amber #E4B363, Slate #6B7280.
- Typography pairing: Source Serif 4 for claim text, IBM Plex Mono for scores and labels.
- Voice/tone: Evidence-first, plain, skeptical, and calm; it says “here is what the evidence supports” without hype.
- Brand application: Starter kit theme config uses these colors, fonts, and mark direction; no image files are required.
- Brand fit: Anchorline looks like a trusted editorial ledger for newsletter writers, not a generic tech dashboard.
