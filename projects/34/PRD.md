# PRD — #34 Food and toxin awakening

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the food and toxin awakening (people are finally waking up to ultra processed food, microplastics, and why everyone feels sick and tired all the time)"

Problem:  
People are waking up to ultra-processed food, additives, microplastics, and environmental toxins, but they lack a simple way to understand what is making them feel sick, tired, foggy, or inflamed. The gap is not information overload; it is a clear, practical path from “I feel bad” to “I can change one thing today.”

Caution:  
No medical claims. Every flag is labelled “common concern, not a diagnosis.” No fear-based copy.

User:  
Maya, 34, a parent in the Den who has fatigue, brain fog, digestive issues, and skin problems. She wants practical food and household toxin awareness without becoming a medical expert. She would pay for a simple tool that helps her identify one common concern and choose one safer swap.

Distribution:  
First channel: his X/Threads and the Den. First named customer/community: Maya, a Den member.

Core loop in 3 steps:
1. Enter a food, product, or habit.
2. See simple risk flags: ultra-processed, additives, plastic packaging, high sugar, inflammatory ingredients.
3. Get one practical swap and log how the user feels after trying it.

Explicit rules — no magic:

Risk-score rule:
- +1 for ultra-processed
- +1 for additives
- +1 for plastic packaging
- +1 for high sugar
- +1 for inflammatory ingredients

Score bands:
- 0–1: low concern
- 2–3: watch
- 4+: swap now

Keyword map:
- “cereal,” “snack,” “pizza,” “chips,” “bread,” “deli,” “instant,” “frozen,” “protein bar” → ultra-processed
- “artificial,” “flavor,” “color,” “preservative,” “sweetener” → additives
- “plastic,” “bottle,” “wrap,” “container,” “microwave” → plastic packaging
- “syrup,” “sugar,” “sweet,” “juice,” “soda,” “ice cream” → high sugar
- “seed oil,” “margarine,” “shortening,” “fried” → inflammatory ingredients

Hardcoded sample dataset written into the page:

| Item | Flags | Score | Plain-language concern | Safer swap |
|---|---|---:|---|---|
| Breakfast cereal | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Oats or eggs |
| Flavored yogurt | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Plain yogurt |
| Soda | additives, high sugar, plastic packaging | 3 | Watch: common concern, not a diagnosis | Sparkling water |
| Energy drink | additives, high sugar, plastic packaging | 3 | Watch: common concern, not a diagnosis | Water or coffee |
| Frozen pizza | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Homemade pizza |
| Chips | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Nuts or popcorn |
| Bread | ultra-processed, additives | 2 | Watch: common concern, not a diagnosis | Sourdough or whole grain |
| Deli meat | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Cooked chicken |
| Microwave meal | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Leftovers |
| Plastic water bottle | plastic packaging, plastic exposure | 2 | Watch: common concern, not a diagnosis | Glass bottle |
| Canned soup | additives, ultra-processed, plastic-lined packaging | 3 | Watch: common concern, not a diagnosis | Homemade soup |
| Ice cream | ultra-processed, additives, high sugar | 3 | Watch: common concern, not a diagnosis | Frozen fruit |
| Protein bar | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Nuts |
| Instant noodles | ultra-processed, additives, plastic packaging | 3 | Watch: common concern, not a diagnosis | Dried pasta plus vegetables |
| Plastic food container | plastic packaging, plastic exposure | 2 | Watch: common concern, not a diagnosis | Glass container |

What to build first:
A single static HTML page only. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

The page includes:
- A search box for foods/products.
- A hardcoded sample dataset of 15 common items written into the page.
- A simple risk score using the explicit scoring rule above.
- Three plain-language reasons for concern, each labelled “common concern, not a diagnosis.”
- One safer alternative from the hardcoded sample dataset.
- A “try this swap” button.
- A short feeling tracker: energy, digestion, skin, mood.
- A “My Swaps” section showing what the user changed, saved only in localStorage.

What NOT to build:
- Medical diagnosis.
- Lab testing.
- Accounts.
- Login.
- AI chatbot.
- Full nutrition database.
- Live data.
- Marketplace.
- Affiliate links.
- Fear-based marketing.
- Complex supplement recommendations.
- Long educational articles.
- Server.
- Backend.
- Payments inside the page.
- Multi-user features.
- Mobile app.

Monetization:
- Buyer: Maya, 34, a parent in the Den with fatigue, brain fog, digestive issues, and skin problems who wants practical food and toxin swaps.
- Price: $9/mo, labelled proposal if unverified.
- What paying adds beyond the free page: the full hardcoded item database, weekly swap plans, and feeling-tracker history saved in localStorage.
- First paid test: Maya signs a pilot and pays $9/mo through D’Vaughn’s existing manual payment process outside the static page by Nov 28, 2026.

Success check:
One named pilot customer, Maya, signs a pilot and pays $9/mo through a manual process, chooses one swap from the hardcoded dataset, and logs a feeling change within 7 days.

Key metrics:
- Secondary usage signals only: 30% of users choose a swap.
- Secondary usage signals only: 20% return to log how they feel.
- Secondary usage signals only: users describe the tool as “simple,” “useful,” and “actionable.”
