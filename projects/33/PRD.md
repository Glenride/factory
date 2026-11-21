# PRD — #33 Programmatic free tools

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for programmatic free tools instead of blog posts. Spin up 200 tiny, hyper-specific calculators, little apps and templates for one niche, rank them, and turn the traffic straight into conversions."

PRD outline: prototype #33

Problem
Blog posts are slow to produce, weakly targeted, and poor at converting. People searching for niche tasks want an immediate tool, not an article. The opportunity is to replace content with programmatic free tools: tiny calculators, templates, and mini-apps that solve one specific problem and capture leads.

User
Maya, a freelance web developer, 28, pricing a $5,000 client project. She needs to know whether her hourly rate covers expenses and profit before sending a proposal. She wants a quick calculator and a template she can use for the next client proposal.

Core loop in 3 steps
1. Keyword map hardcoded in the page:
   - "freelancer hourly rate calculator" → Freelancer Hourly Rate Calculator
   - "freelancer project pricing template" → CTA: "Get the pricing template — $19"
   - "freelancer rate review" → CTA: "Book a rate review — $126/hr"

2. Ranking rule: use this hardcoded scoring table.
   | Tool candidate | Search intent score | Conversion potential score | Ease score | Total |
   |---|---:|---:|---:|---:|
   | Freelancer Hourly Rate Calculator | 3 | 3 | 3 | 9 |
   | Freelancer project pricing template | 2 | 3 | 2 | 7 |
   | Freelancer ad revenue estimator | 2 | 2 | 2 | 6 |
   | Freelancer shipping cost calculator | 1 | 2 | 2 | 5 |

3. Conversion rule: after the calculator produces a valid result, show one CTA only: "Get the pricing template — $19". If the result is invalid, show an error and no CTA.

Monetization
- Buyer: Maya, a freelance web developer pricing a $5,000 client project.
- Price: $19 for the Freelancer Pricing Template (proposal); $126/hr for a rate review (his First Build rate).
- What paying adds beyond the free page: the full template pack plus D'Vaughn's review of their rate.
- First paid test: Maya, a freelance web developer from his X/Threads/LinkedIn, pays $19 for the Freelancer Pricing Template by Dec 5, 2026.

Distribution
- First channel: his X/Threads and LinkedIn; first named customer/community: Maya, a freelance web developer in his X/Threads audience.

What to build first
Build one static HTML page for Freelancer Hourly Rate Calculator. Browser localStorage is the only persistence. The page includes:
- input fields: project value, expenses, target profit, estimated hours
- calculation rule: hourly rate = (project value - expenses - target profit) / estimated hours; if estimated hours <= 0, show error
- result output: hourly rate and short explanation
- hardcoded sample dataset: project value $5,000, expenses $300, target profit $1,000, estimated hours 20, result $210/hr
- CTA: "Get the pricing template — $19"
- local click counter on the CTA stored in localStorage. No analytics.

The 200-tool system is a next step after the prototype, not the prototype.

What NOT to build
Do not build:
- a full app
- sign-in, saved profiles, or multi-user state
- dashboards
- complex backend, server, database, or payment processing on the page
- live data, analytics, or traffic tracking beyond localStorage click counter
- multiple niches
- advanced SEO tooling
- polished design
- a content management system
- a mobile app, chatbot, or anything requiring maintenance before validation

Success check
One freelancer buys the $19 template after completing the calculator. Specifically: Maya, a freelance web developer from his X/Threads/LinkedIn, pays $19 for the Freelancer Pricing Template by Dec 5, 2026. localStorage click counts are secondary only.

Key metric
CTA click-to-purchase rate for the one prototype page, measured by the external template purchase; localStorage click count is secondary.
