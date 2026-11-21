# PRD — #10 Rooms that push back on your ideas

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for people who miss being told they're wrong. AI agrees with everything you say now. Real rooms where smart people actually push back on your ideas are becoming a luxury."

PRD outline: Prototype #10 — Disagreement Room

Problem: AI increasingly agrees with users, and real rooms where smart people push back are becoming rare. People miss being told they are wrong, especially when making decisions, building ideas, or testing plans.

User: Professionals, founders, writers, researchers, managers, and curious people who want honest critique rather than affirmation. They have ideas but lack access to credible, adversarial, respectful challenge.

Core loop in 3 steps:
1. User submits an idea, claim, plan, or draft with context: goal, audience, constraints, and confidence level.
2. The system creates a “pushback room” with 3 distinct challengers: Skeptic, Operator, and Contrarian. Each gives one objection, one question, and one test.
3. User revises the idea or accepts a verdict. The room ends with a summary: what is weak, what still stands, and what to test next.

What to build first: Single HTML page with:
- Idea input box
- Context fields: goal, audience, constraints, confidence
- “Challenge me” button
- Output panel with 3 personas
- Each persona shows: objection, question, suggested test
- “Revise” button to rerun critique on updated idea
- Simple verdict: weak, mixed, strong
- Optional share link

What NOT to build: accounts, chat history, multiplayer rooms, voice, mobile app, complex persona systems, moderation tools, dashboards, integrations, paid plans, real-time video, social feeds.

Success check: A user submits a vague idea and leaves with at least one concrete objection they can act on. Measure whether users revise their idea, say the critique changed their thinking, and find the output more useful than generic AI agreement.
