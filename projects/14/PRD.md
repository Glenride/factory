# PRD — #14 One obsessive recommender

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the friend with great recommendations (nobody trusts Yelp reviews etc anymore because it's all bots and SEO, people will pay one obsessive person to just tell them where to eat and what to buy)"

Problem: People distrust mass reviews because they are polluted by bots, SEO, and paid influence. They want a trusted human curator who knows their taste and can recommend where to eat, buy, or experience things without noise.

User: A busy person who wants high-quality recommendations from one obsessive, trustworthy friend-like curator. They do not want to browse, filter, or compare. They want: “Tell me what to do.”

Core loop:
1. User shares taste, budget, location, and constraints.
2. Curator gives a short, confident recommendation with a reason.
3. User acts, rates the recommendation, and the curator learns their preferences.

What to build first:
A single HTML page with:
- A simple “Ask for a recommendation” form.
- Fields: city, occasion, budget, dietary needs, vibe, time available.
- A “Curator answer” section showing one recommendation.
- A short reason: “Why this fits you.”
- A “Was this good?” yes/no button.
- A small profile section showing the curator’s taste tags.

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

Success check:
A user can enter a simple request, receive one clear recommendation, understand why it was chosen, and indicate whether it worked. If users return with a follow-up request, the loop is working.
