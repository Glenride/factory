# PRD — #17 Warm, not creepy AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for helpful without being creepy. AI is getting very personal very fast. Whoever figures out how to make it feel warm instead of weird owns consumer tech."

Problem: AI assistants increasingly personalize interactions, but users feel watched, judged, or manipulated when systems infer too much too fast. The goal is helpful warmth without creepy surveillance.

User: Maya Chen, a 34-year-old product manager at Clarity Assistant, a small AI assistant startup whose assistant just added personalization without explanation and is losing user trust. She wants a demo that shows how an assistant can use one personal detail transparently and let the user remove it.

Core loop in 3 steps:
1. The page loads one hardcoded sample task: "Plan a dinner for 4 people."
2. The page shows one stated personal detail only if the sample task contains the keyword "vegetarian": detail = "vegetarian".
3. The page shows three controls: "Ask me," "Why did you use this?", and "Forget this." Each control applies a canned rule:
   - "Ask me": show canned reply "I can suggest vegetarian dinner ideas."
   - "Why did you use this?": show canned reason "I used 'vegetarian' because the sample task contains the keyword 'vegetarian'."
   - "Forget this": remove "vegetarian" from localStorage and show canned reply "I removed 'vegetarian'. The next reply will use no personal detail."

What to build first: a single static HTML page prototype with a scripted 3-exchange demo with canned replies. The page shows three controls: "Ask me," "Why did you use this?" and "Forget this." Each control shows or removes one stated personal detail. No free-text chat, no reasoning. Browser localStorage is the only persistence. The original “chat interface” is replaced by this scripted canned demo.

Hardcoded sample dataset:
| Sample task | Keyword rule | Stated personal detail | Canned reply after Ask me | Canned reply after Why did you use this? | State after Forget this |
|---|---|---|---|---|---|
| Plan a dinner for 4 people | If task contains "vegetarian", use detail "vegetarian" | vegetarian | I can suggest vegetarian dinner ideas. | I used "vegetarian" because the sample task contains the keyword "vegetarian". | "vegetarian" is removed from localStorage; next reply uses no personal detail. |

What NOT to build: no hidden user profiles, no long-term memory by default, no emotion detection, no background data collection, no social graph, no voice analysis, no predictive personalization, no dark patterns, no “we know you better than you know yourself” messaging. Also: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

Success check: A user can see exactly what detail was used, why, and remove it in one click — and one assistant maker asks for the pattern spec; the prototype is considered successful only if one named assistant maker signs a pilot or pays $374.50 for the pattern-spec audit. Usage counts are secondary only.

Monetization
Buyer: Clarity Assistant’s product team. No standalone consumer buyer. This is a demo and a consulting asset, not a product.
Price: $374.50 audit (proposal).
What paying adds beyond the free page: the full pattern spec plus D'Vaughn's review.
First paid test: Clarity Assistant’s product team pays $374.50 for a transparency audit of their assistant’s personalization by Dec 1, 2026.

Distribution: First channel: D'Vaughn's Threads/X bot posts the static demo link; first named customer/community: Clarity Assistant’s product team pilot.

Note: Consider folding this into #15 as its transparency layer instead of shipping it alone.
