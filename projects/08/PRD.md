# PRD — #08 What you are good for next after AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for people whose ego just got bruised by AI. Millions of smart people are realizing their job was mostly pattern matching. Help them figure out what they're good for next."

PRD #08: Ego Bruise Recovery for Pattern-Matchers

Problem:  
Many smart professionals are realizing their value was largely pattern matching, and AI is exposing that. This creates ego bruising, identity confusion, and paralysis. They need a fast way to move from “I’m obsolete” to “I can redirect my strengths.”

User:  
Alicia, 34, senior operations analyst at Northwind Consulting. Her AI tool now drafts weekly status reports, summarizes tickets, and sorts routine decisions. She feels her job is mostly pattern matching and wants a fast way to identify what human judgment she still owns and what next role or workflow to try.

Core loop in 3 steps:  
1. Name the bruise: user describes what AI just made them feel bad about.  
2. Extract the real skill: the page selects a hardcoded mapping row based on keywords in the input.  
3. Suggest next moves: the page displays 3 practical paths from the hardcoded mapping table.

Hardcoded mapping table — sample dataset written into the page:

Rule: the page checks the input for these keywords in order. If a keyword matches, show that row. If multiple match, show the first matching row. If none match, show the default row. No AI, no inference, no live data.

| Keyword match | Pattern-matching part | Human part | 3 next moves | One experiment this week |
|---|---|---|---|---|
| reports, status, summary | Drafting routine summaries and templated updates | Framing decisions, choosing what matters, explaining tradeoffs | Move from report writer to decision-brief owner; build a weekly decision brief; present one recommendation to a manager | Write one 1-page decision brief for a real meeting |
| customer questions, support, tickets | Answering known questions and routing routine issues | Handling exceptions, building trust, escalating judgment calls | Become an escalation specialist; design customer decision trees; review AI answer quality | Handle one complex customer exception and document why AI could not solve it |
| marketing copy, ads, content | Generating standard copy and variations | Positioning, brand voice, audience judgment | Move from copy producer to positioning strategist; run copy tests; build a brand voice guide | Rewrite one campaign brief around a human insight |
| spreadsheets, data, metrics | Sorting, aggregating, spotting obvious trends | Choosing metrics, interpreting context, making tradeoffs | Become a decision analyst; define metric meanings; run scenario reviews | Create one decision memo with assumptions, risks, and next steps |
| tasks, scheduling, workflow | Routing routine tasks and organizing steps | Prioritizing importance, coordinating people, making judgment calls | Become a workflow owner; design team priorities; run weekly reviews | Run one priority triage meeting with a real team |
| code, automation, scripts | Writing boilerplate code and repetitive scripts | Defining requirements, constraints, integration, testing | Become an automation architect; specify requirements; review outputs | Define one automation spec and test it manually |

Default row if no keyword matches:

| Keyword match | Pattern-matching part | Human part | 3 next moves | One experiment this week |
|---|---|---|---|---|
| no match | Routine retrieval, templating, sorting, summarizing | Judgment, framing, tradeoffs, persuasion, coordination | Move from output producer to decision owner; build a decision brief; run a weekly review | Write one decision brief for a real meeting |

What to build first:  
Single static HTML page with:

- One input: “What did AI just make me feel bad about?”
- One button: “Find my real skill”
- Output:
  - “Your pattern-matching part”
  - “Your human part”
  - “3 next moves”
  - “One experiment to try this week”
- Simple copy, no login, no dashboard.
- The mapping table above is hardcoded into the page as sample data.
- The page does not generate new paths. It selects from the hardcoded table.
- The page is one static HTML file. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app.
- Browser localStorage is the only persistence. If the page saves the last result, it saves it only on the same browser.

What NOT to build:  
- No AI chatbot  
- No career assessment  
- No long onboarding  
- No saved profiles across devices  
- No analytics  
- No complex recommendation engine  
- No emotional coaching  
- No job marketplace  
- No server  
- No backend  
- No accounts/login  
- No in-page payments  
- No database  
- No live data  
- No multi-user features  
- No mobile app  

Monetization:  
- Buyer: Alicia, senior operations analyst at Northwind Consulting, whose pattern-matching work just got automated.  
- Price: $49 one-time repositioning sprint, labelled proposal; $126/hr for a 1-hour review, using his First Build rate.  
- What paying adds beyond the free page: a repositioning sprint worksheet plus D’Vaughn’s review of the user’s 3 paths.  
- First paid test: Alicia pays $49 for the repositioning sprint by Nov 28, 2026, after using the page to identify 3 paths.

Distribution: First channel: D’Vaughn’s LinkedIn and X/Threads; first named customer/community: Alicia, senior operations analyst at Northwind Consulting, with the Den professional community as the first community test.

Success check:  
One named pilot customer — Alicia, senior operations analyst at Northwind Consulting — signs a pilot or pays $49 for the repositioning sprint and leaves with one experiment scheduled this week.

Key metric:  
Secondary only: completed inputs and localStorage-saved results on one browser. These do not count as success unless the named buyer pays or signs a pilot.
