# PRD — #31 Infinite creative testing

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Round 2 fix Nov 21, 2026 from review: [round2-gaps-2026-11-21.md](reviews/round2-gaps-2026-11-21.md).

Source thesis: "build for infinite creative testing. Some brands are lighting money on fire on Meta because their ads die in 10 days. Build an automated pipeline that pumps out 100 fresh UGC and static ad variations a week based on what's actually converting in their ad account."

PRD outline: Prototype #31 — Infinite Creative Testing

Problem: Meta ads fatigue quickly. Many brands waste spend because creatives stop converting after 7–10 days. They need a continuous supply of fresh UGC and static ad variations based on what is already converting in their ad account. This prototype does not build the automated pipeline. It builds one static HTML page that turns a hardcoded winning-ad dataset into 5 scripted creative-testing briefs.

User: A DTC/e-commerce brand owner, 28–45, running Meta ads for a physical product, whose last ad stopped converting after 7–10 days and who would pay $500/week for a hand-run creative-testing brief pack.

Core loop in 3 steps:
1. Pick a product from a hardcoded product list. Default: Reynard's 30-Day Ruck Reset, $19. The Bundle is draft until flipped and tested. The selected product is saved in browser localStorage only.
2. Pick one winner from a hardcoded competitor-winner table. The page does not pull live ad-account data. It uses this fixed dataset and this fixed variation rule.
3. Export a copyable CSV/JSON of the 5 generated briefs. No ad generation, no Meta API, no upload, no live performance feedback.

Hardcoded rules and sample dataset:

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
| If user selects another winner | The page uses that row exactly as written |
| No live scoring | The page does not calculate live ad performance |
| No ad-account access | The page does not connect to Meta, TikTok, or any ad account |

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

M4 and Reynard's pilot facts:

- M4 is not live yet. No variation on this page is an M4 render. The pilot runs by hand / Motion Bot / vidbot until M4 Phase 1 is verified live. The case study must label the render path honestly.
- Hero product: Reynard's 30-Day Ruck Reset, $19.
- Bundle: draft until flipped and tested.
- Pilot: organic only, $0 ad spend.
- Winner source: competitor ad running 60+ days, never "Reynard's best converting ad" because Reynard's has zero paid orders and no ad account history.

What to build first: A single HTML page that is the creative-testing brief builder and preview. The user picks a product (default: Reynard's 30-Day Ruck Reset, $19), picks one winning ad from a hardcoded list of 5 competitor winners sourced from Meta Ad Library / TikTok Creative Center, 60+ days active, and the page generates 5 scripted variation briefs (hook / body / CTA) plus a preview grid. Export is a copyable CSV/JSON of the 5 briefs. No ad generation, no Meta API, no upload.

What NOT to build: full Meta API integration, automated ad launching, AI video generation, billing, multi-user accounts, attribution dashboards, advanced ML models, campaign management, or a full creative production system. Do not build a polished SaaS platform yet. This is one static HTML page only: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence. The original promise of pulling performance data from the ad account is replaced by the hardcoded competitor-winner table above.

Monetization:
- Buyer: Reynard's for the pilot, then a DTC/e-commerce brand owner running Meta ads for a physical product whose ads stop converting after 7–10 days.
- Price: proposals from the M4 deep dive: $0 proof-only pilot; $500/week starter for 20 variations; $1,500/week full for 100 variations; or $2,520 flat for a 4-week sprint.
- What paying adds beyond the free page: hand-run variation briefs, case-study packaging, render-path labeling, and a repeatable creative-testing workflow outside the static page.
- First paid test: Reynard's signs a $0 proof-only pilot by Day 7; then one external brand named in the case study pays $500/week for 20 hand-run variation briefs by Day 14.

Distribution: First channel: Reynard's pilot case study

Success check:
- Reynard's signs a $0 proof-only pilot by Day 7.
- One external brand named in the case study pays $500/week for 20 hand-run variation briefs by Day 14.
- Usage counts are secondary only.
