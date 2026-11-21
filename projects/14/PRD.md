# PRD — #14 One obsessive recommender

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the friend with great recommendations (nobody trusts Yelp reviews etc anymore because it's all bots and SEO, people will pay one obsessive person to just tell them where to eat and what to buy)"

Problem: People distrust mass reviews because they are polluted by bots, SEO, and paid influence. They want a trusted human curator who knows their taste and can recommend where to eat, buy, or experience things without noise.

User: Marcus, 34, a Cincinnati marketing manager who just lost a Friday dinner date because Yelp and Google reviews gave him generic, noisy options. He has $40–80 to spend, wants one confident recommendation, and would pay $5 to avoid wasting time.

Core loop:
1. User shares taste, budget, location, and constraints.
2. The page matches the form inputs (city, occasion, budget, vibe) against a hardcoded recommendation table of 10–15 picks, and shows one pick with its reason.
3. User acts, rates the recommendation, and the rating is stored only in browser localStorage on that device. The curator is a human service; the page is the intake form and the demo.

Recommendation rule:
- The page does not learn preferences.
- The page does not search live data.
- The page does not run an algorithm.
- The page selects the first hardcoded row that matches: city, occasion, budget band, vibe, and dietary need.
- If no exact row matches, the page selects the closest row by city and occasion, then by budget band, then by vibe.
- The curator manually updates the hardcoded table offline; the static page only displays the current table.

Hardcoded recommendation table:

| City | Occasion | Budget band | Vibe | Dietary need | Pick | Reason |
|---|---|---|---|---|---|---|
| Cincinnati | Dinner | $25–50 | Casual | None | The Old Market | Reliable neighborhood spot with strong comfort food and low decision noise. |
| Cincinnati | Dinner | $50–80 | Romantic | None | The Rookery | Better for a date because it feels intentional rather than generic. |
| Cincinnati | Dinner | $25–50 | Casual | Vegetarian | The Old Market | Has enough vegetarian-friendly options without forcing a complicated search. |
| Cincinnati | Dinner | $50–80 | Romantic | Vegetarian | The Rookery | Vegetarian options are easier to navigate in a more curated setting. |
| Cincinnati | Lunch | $10–25 | Quick | None | The Old Market | Fast, familiar, and good for a low-risk midday choice. |
| Cincinnati | Lunch | $10–25 | Quick | Vegetarian | The Old Market | Vegetarian lunch options are simple and predictable. |
| Cincinnati | Date night | $50–80 | Romantic | None | The Rookery | Best fit when the user wants one confident answer instead of browsing. |
| Cincinnati | Date night | $50–80 | Romantic | Vegetarian | The Rookery | Works for vegetarian guests without making the recommendation feel risky. |
| Cincinnati | Work meal | $25–50 | Casual | None | The Old Market | Good for a practical, no-drama meal with coworkers. |
| Cincinnati | Work meal | $25–50 | Casual | Vegetarian | The Old Market | Vegetarian-friendly enough for a mixed group. |
| Cincinnati | Weekend brunch | $10–25 | Casual | None | The Old Market | Low-risk brunch choice for a relaxed weekend plan. |
| Cincinnati | Weekend brunch | $10–25 | Casual | Vegetarian | The Old Market | Vegetarian brunch options are easy to explain and easy to trust. |
| Cincinnati | Gift shopping | $20–50 | Curated | None | Cincinnati Food & Drink gift market | Fits when the user wants one place to buy a thoughtful local gift. |
| Cincinnati | Gift shopping | $20–50 | Curated | Vegetarian | Cincinnati Food & Drink gift market | Good for vegetarian-friendly gift items without needing a broad search. |
| Cincinnati | Event | $25–50 | Curated | None | Cincinnati Food & Drink community event | Best when the user wants a local, human-vetted experience rather than a tourist trap. |

What to build first:
A single static HTML page with:
- A simple “Ask for a recommendation” form.
- Fields: city, occasion, budget, dietary needs, vibe, time available.
- A “Curator answer” section showing one recommendation from the hardcoded table above.
- A short reason: “Why this fits you.”
- A “Was this good?” yes/no button.
- A small profile section showing the curator’s taste tags.
- Browser localStorage only for storing the current device’s last form inputs and yes/no answer.
- No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app.

What NOT to build:
- User accounts.
- Search engine.
- Review system.
- Maps.
- Ratings from strangers.
- Business profiles.
- Payment flow.
- Recommendation algorithm.
- Mobile app.
- Social feed.
- Multiple curators.
- Live data.
- Backend.
- Database.
- Login.
- Chatbot.
- Multi-user collaboration.
- Live curator learning.

Monetization:
- Buyer: Marcus, a 34-year-old Cincinnati marketing manager who wants one confident recommendation instead of browsing reviews.
- Price: Proposal: $5 per recommendation; $10–25/mo for unlimited asks (unverified).
- What paying adds beyond the free page: A real human curator, D'Vaughn, answers within 24 hours outside the static page instead of the hardcoded table.
- First paid test: Marcus pays $5 for one Cincinnati dinner recommendation within 7 days of the page being shared.

Distribution: First channel: D'Vaughn's X/Threads posts via the bot only; first named customer/community: Marcus and the Cincinnati Food & Drink community.

Success check: Marcus signs a pilot and pays $5 for one Cincinnati recommendation; usage counts are secondary only.
