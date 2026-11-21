# PRD — #05 One trusted source

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the death of "everyone agrees" (you can find a chart or a podcast clip to prove any point now, people are starving for one source they actually trust)"

PRD #05: Trust Anchor

Problem:
The death of “everyone agrees” is not caused by lack of information. It is caused by the collapse of shared trust. People can now find a chart, podcast clip, expert quote, or viral post to prove almost any point. The real problem is that users cannot tell which source is trustworthy, which evidence is strongest, and what conclusion is stable enough to act on. This prototype is a static trust anchor: it does not crawl live sources, does not search the web, and does not generate new evidence. It uses a hardcoded sample dataset and explicit scoring rules to show whether a claim is supported, contested, weak, or unknown.

User:
Maya, 38, an independent newsletter writer in Austin who just lost a sponsor after a reader challenged a contested claim in her draft. She wants one static page that shows the strongest for/against evidence, a source trust score, a verdict label, and the next best question to ask before she publishes.

Core loop in 3 steps:
1. User enters a claim or question. The page filters the hardcoded sample dataset using the keyword map below. If no keyword matches, the page shows the default preloaded claim: “Remote work increases productivity.”
2. The page shows 3–5 preloaded example claims, each with hardcoded for/against evidence cards, a source trust score, and a verdict label.
3. User receives a clear verdict: supported, contested, weak, or unknown, with a short explanation and the next best question to ask.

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
| Vaccines cause autism. | 2023 viral post: anecdotal claim from anonymous parent. Source trust: anonymous viral post, trust 1. Evidence strength: anecdote, +0. | 2024 CDC/WHO review: no link found. Source trust: government agency, trust 4. Evidence strength: direct primary source, +2. | 0 | 2 | weak | A peer-reviewed study with a large sample showing a causal link between vaccines and autism.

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

What to build first:
Single static HTML page with:
- claim input box that filters the hardcoded sample dataset using the keyword map above
- evidence cards for and against the selected claim from the hardcoded sample dataset
- source trust score shown on each evidence card
- confidence label
- “what would change my mind” section from the hardcoded sample dataset
- simple claim strength meter using the rule above
- one preloaded example claim: “Remote work increases productivity.”
- localStorage only for saving the last viewed claim and verdict on one browser/device
- no server, no backend, no accounts/login, no in-page payments, no chatbot, no database, no live data, no multi-user, no mobile app

What NOT to build:
- full search engine
- social feed
- user accounts
- recommendation algorithm
- live news crawling
- complex fact-checking workflow
- mobile app
- payment processing inside the page
- broad topic coverage

Monetization:
- Buyer: Maya, 38, independent newsletter writer in Austin who needs trusted verdicts before publishing contested claims.
- Price: $5/mo proposal, unverified.
- What paying adds beyond the free page: a manually delivered weekly verdict brief on a claim the buyer picks, plus a hardcoded archive of past verdicts. The prototype page can show a sample paid brief unlocked by a manually issued access code stored in localStorage.
- First paid test: Maya and four Den readers pay $5 each for the first weekly verdict brief by Dec 5, 2026.

Distribution: First channel: the Den and his X/Threads; first named customer/community: Maya and the Den.

Success check:
Maya pays $5 for the weekly verdict brief and can state the verdict and the strongest counter-evidence for one claim. Secondary usage counts: number of claims viewed, verdicts saved in localStorage, and clicks are secondary signals only.
