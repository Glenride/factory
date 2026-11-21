# PRD — #04 Focus and attention protection

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for protecting people's brains (feeds are turning everyone's attention to mush, tools that protect your focus and mood are an easy sell)"

PRD outline: Prototype #04 — Brain Shield

Problem:
People are losing focus and emotional stability because feeds, notifications, and endless scrolling fragment attention. Existing tools are either too abstract, too complex, or too focused on productivity rather than protecting mental clarity.

User:
A person who wants to protect attention, reduce compulsive scrolling, and feel calmer during the day. They are not looking for a full wellness platform. They want a simple, immediate tool that helps them notice when their brain is being pulled into mush and gives them a way to interrupt it.

Core loop in 3 steps:
1. Check: The user opens the page and answers a quick “brain state” check: distracted, anxious, overstimulated, focused, or calm.
2. Interrupt: The tool gives one clear action based on the state: pause, breathe, remove one feed, set a 10-minute focus window, or stop checking for 30 minutes.
3. Protect: The user records what they protected and sees a simple daily score: focus protected, interruptions reduced, mood improved.

What to build first:
A single HTML page with:
- A short title: “Protect your brain for 10 minutes.”
- A 3-question brain check: “How is your attention right now?”
- A button that generates one protective action.
- A simple “done” button that logs the action.
- A small daily summary: “You protected 2 focus blocks today.”
- No accounts, no dashboards, no analytics, no social features.

What NOT to build:
- No feed integration.
- No browser extension.
- No mobile app.
- No AI chatbot.
- No gamification.
- No streaks, badges, or leaderboards.
- No complex settings.
- No onboarding flow.
- No privacy policy page unless absolutely required.
- No multi-user features.

Success check:
The prototype succeeds if a user can open the page, answer the brain check, receive one useful action, complete it, and feel slightly more focused or calmer within 5 minutes. The key signal is not engagement. The key signal is interruption: the user stops a harmful behavior and returns with a clearer mind.
