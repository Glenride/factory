# PRD — #39 Attention-span recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the death of the attention span. Smart adults can't even sit through a movie without checking their phone or finish a book anymore, and they're starting to hate themselves for it."

PRD outline — Prototype #39: Attention Repair

Problem: Smart adults want to finish movies, books, and long-form content, but their attention is fragmented by notifications, multitasking, and low tolerance for boredom. They feel guilty, not lazy.

User: Adults 25-45 who value learning, entertainment, and self-control but struggle to sustain focus. They already own content; they need a way to protect attention without adding another app.

Core loop in 3 steps:
1. Pick one thing to finish: a movie, chapter, article, or podcast.
2. Start a protected focus session: the page blocks distractions, shows a simple progress bar, and prompts only when attention drifts.
3. End with a tiny reflection: “Did I stay present?” plus a streak and one next action.

What to build first: a single HTML page with:
- input for content type and duration
- focus timer
- distraction log: user taps “I checked my phone” or “I got distracted”
- progress bar
- end screen with streak and reflection
- local storage only

What NOT to build: accounts, mobile app, AI coaching, social feeds, gamification, content library, analytics dashboard, notifications, integrations, or anything that creates more interruptions.

Success check: In a 10-minute test, users can start a session, log at least one distraction, finish the session, and return the next day. The key signal is not perfect focus, but reduced self-blame and increased willingness to try again.
