# PRD — #39 Attention-span recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the death of the attention span. Smart adults can't even sit through a movie without checking their phone or finish a book anymore, and they're starting to hate themselves for it."

PRD outline — Prototype #39: Attention Repair

Problem: Smart adults want to finish movies, books, and long-form content, but their attention is fragmented by notifications, multitasking, and low tolerance for boredom. They feel guilty, not lazy.

User: Adults 25-45 who value learning, entertainment, and self-control but struggle to sustain focus. Concrete user: Maya, 32, marketing manager, owns a 300-page book and a 2-hour movie, loses 40 minutes/day to phone checking, and would pay $19 to finish one book chapter without guilt.

Core loop in 3 steps:
1. Pick one thing to finish: a movie, chapter, article, or podcast.
2. Start a focus session: The page runs a focus timer and a distraction log. The user taps "I checked my phone" when attention drifts. Nothing is blocked outside the page. The page shows a progress bar using the rule: progress = elapsed_seconds / duration_seconds * 100.
3. End with a tiny reflection: “Did I stay present?” plus sessions completed: N and one next action.

Explicit rules:
- Session target: duration entered by user. If no duration is entered, use hardcoded sample dataset: Movie 120 min, Book chapter 30 min, Article 15 min, Podcast 45 min.
- Distraction log: each tap of "I checked my phone" or "I got distracted" increments distraction_count by 1. No detection outside the page.
- End screen: sessions_completed = previous localStorage sessions_completed + 1. Reflection text selected by keyword map:

| Distractions logged | End screen message |
|---|---|
| 0 | "You stayed present." |
| 1-3 | "You noticed drift and kept going." |
| 4+ | "You logged drift; next session: 25 min." |

What to build first: a single static HTML page with:
- input for content type and duration
- focus timer
- distraction log: user taps “I checked my phone” or “I got distracted”
- progress bar
- end screen with sessions completed: N and reflection
- Browser localStorage only

What NOT to build: accounts, mobile app, AI coaching, social feeds, gamification, content library, analytics dashboard, notifications, integrations, server, backend, payments, chatbot, database, live data, multi-user, or anything that creates more interruptions.

Monetization
- Buyer: Maya, 32, marketing manager, adult 25-45 who owns content but cannot finish it.
- Price: $19 one-time for the "finish a book" pack (proposal).
- What paying adds beyond the free page: a static "finish a book" pack with a 7-day reading plan, 25-minute session templates, and a weekly check-in checklist hardcoded in the page.
- First paid test: Maya, or a Den member, pays $19 for the pack by Nov 30, 2026 and completes one 25-minute session with at least one distraction logged.

Distribution: First channel: his X/Threads via the bot; first named customer/community: the Den.

Success check: One buyer pays $19 for the pack and finishes one session with at least one distraction logged. Secondary: sessions_completed increases by 1 in localStorage.
