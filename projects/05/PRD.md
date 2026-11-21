# PRD — #05 One trusted source

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the death of "everyone agrees" (you can find a chart or a podcast clip to prove any point now, people are starving for one source they actually trust)"

PRD #05: Trust Anchor

Problem:
The death of “everyone agrees” is not caused by lack of information. It is caused by the collapse of shared trust. People can now find a chart, podcast clip, expert quote, or viral post to prove almost any point. The real problem is that users cannot tell which source is trustworthy, which evidence is strongest, and what conclusion is stable enough to act on.

User:
A skeptical, curious person who wants to understand a contested issue without being manipulated by partisan media, influencers, or algorithmic outrage. They do not want another feed. They want one reliable place to test claims, compare evidence, and see what is still uncertain.

Core loop in 3 steps:
1. User enters a claim or question.
2. The system shows the strongest supporting evidence, strongest opposing evidence, source credibility, and unresolved uncertainty.
3. User receives a clear verdict: supported, contested, weak, or unknown, with a short explanation and the next best question to ask.

What to build first:
Single HTML page with:
- claim input box
- evidence cards for and against the claim
- source trust score
- confidence label
- “what would change my mind” section
- simple claim strength meter
- one preloaded example claim

What NOT to build:
- full search engine
- social feed
- user accounts
- recommendation algorithm
- live news crawling
- complex fact-checking workflow
- mobile app
- monetization
- broad topic coverage

Success check:
A user can take a vague, contested claim, see the best evidence and counter-evidence, and leave with a clearer confidence level. If they say, “I still disagree, but I understand why this claim is strong or weak,” the prototype works.
