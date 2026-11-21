# PRD — #24 Serendipity discovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for finding things you didn't know to search for (algorithms just feed you more of what you clicked yesterday, people miss stumbling onto something totally different)"

PRD outline: prototype #24

Problem
Current discovery systems optimize for engagement by showing more of what users already clicked. This creates narrow feeds, predictable results, and missed opportunities. People often want to find things they did not know to search for, but existing search and recommendation tools do not create useful serendipity.

User
Curious users who want to explore ideas, products, tools, articles, or topics outside their usual interests. They are not trying to solve a specific task. They want to discover something unexpected but relevant enough to feel useful.

Core loop in 3 steps
1. User enters a broad interest, mood, or vague question.
2. The system surfaces a small set of unexpected but related items from different categories.
3. User reacts with “interesting,” “not for me,” or “save,” and the system adjusts future surprises without collapsing into a narrow feed.

What to build first
Build a single HTML page with:
- One input box for a vague prompt.
- A “Surprise me” button.
- A list of 5 discovery cards.
- Each card shows title, short description, category, and why it is unexpected.
- Buttons: interesting, not for me, save.
- A simple local state that stores recent reactions.
- A basic rule that avoids repeating the same category too often.

What NOT to build
Do not build:
- Accounts
- Personalization profiles
- Large recommendation models
- Infinite feeds
- Analytics dashboards
- Search engine integration
- Complex ranking logic
- Mobile app
- Backend database
- Social sharing

Success check
The prototype succeeds if a user can enter a vague prompt, receive 5 items that feel different from their usual interests, and choose at least one item they would not have searched for. The key signal is not clicks alone, but the user saying: “I did not know I wanted this.”
