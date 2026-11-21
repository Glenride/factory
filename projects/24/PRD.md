# PRD — #24 Serendipity discovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Round 2 fix Nov 21, 2026 from review: [round2-gaps-2026-11-21.md](reviews/round2-gaps-2026-11-21.md).

Source thesis: "build for finding things you didn't know to search for (algorithms just feed you more of what you clicked yesterday, people miss stumbling onto something totally different)"

PRD outline: prototype #24

## Problem

Current discovery tools optimize for engagement by showing more of what users already clicked. This creates narrow feeds, predictable results, and missed opportunities. People often want to find things they did not know to search for, but existing search and recommendation tools do not create useful serendipity.

## User

A 34-year-old independent consultant in Austin who just lost a client and has 30 minutes to find a tool, article, product, topic, or community that could spark a new offer. They are skeptical of feeds and want a concrete surprise they can act on.

## Core loop in 3 steps

1. User enters a broad interest, mood, or vague question.
2. The page holds a hardcoded deck of 20 items across 5 categories. “Surprise me” draws 5 cards using the explicit rules below, never repeating a category more than twice in a row.
3. User reacts with “interesting,” “not for me,” or “save.” The reaction is stored in localStorage and biases the next draw by one rule: saved categories appear less often, not more.

### Explicit draw rules

#### Hardcoded sample dataset written into the PRD

| Category | Item | Short description | Why unexpected |
|---|---|---|---|
| Tools | One-page project note tool | A tool for turning scattered ideas into one-page plans | Unexpected because it is not a full productivity suite |
| Tools | Client-offer calculator | A simple calculator for pricing a new consulting offer | Unexpected because it connects discovery to revenue |
| Tools | Local bookmark organizer | A tool for grouping saved links by project instead of topic | Unexpected because it reduces feed noise |
| Tools | Prompt-to-outline helper | A tool that turns a vague idea into a short outline | Unexpected because it helps users start without a plan |
| Articles | Why niche communities outperform broad feeds | An article about small communities producing better discovery | Unexpected because it challenges mainstream feed logic |
| Articles | The hidden value of side projects | An article about low-stakes experiments that become offers | Unexpected because it reframes hobby work as strategy |
| Articles | How consultants find new clients without ads | An article about referral loops and niche positioning | Unexpected because it connects discovery to client acquisition |
| Articles | Why people miss useful tools | An article about search behavior and missed opportunities | Unexpected because it explains the problem the page solves |
| Products | Analog planner for consultants | A physical planner for weekly client discovery | Unexpected because it is not digital |
| Products | Micro-consulting offer kit | A product for packaging a small consulting service | Unexpected because it turns discovery into a sellable offer |
| Products | Niche newsletter template | A template for a small audience-focused newsletter | Unexpected because it is a discovery channel, not just content |
| Products | Community event checklist | A checklist for running a small local meetup | Unexpected because it turns online discovery into offline action |
| Topics | Micro-consulting offers | A topic about selling small, specific services | Unexpected because it is narrower than general consulting |
| Topics | Local business discovery | A topic about finding nearby opportunities | Unexpected because it is not a broad online search topic |
| Topics | Side-project monetization | A topic about turning experiments into paid work | Unexpected because it connects curiosity to revenue |
| Topics | Audience-first content | A topic about creating content for a specific person | Unexpected because it opposes mass-feed thinking |
| Communities | Indie tool builders | A community for people building small software tools | Unexpected because it is niche and practical |
| Communities | Local consultant meetups | A community for consultants in one city | Unexpected because it is local, not algorithmic |
| Communities | Newsletter writers | A community for people writing small niche newsletters | Unexpected because it supports discovery through writing |
| Communities | Side-project founders | A community for people testing small products | Unexpected because it is low-stakes but useful |

#### Keyword map

| Keyword in prompt | Category boost |
|---|---|
| “tool” | Tools +3 |
| “article” | Articles +3 |
| “product” | Products +3 |
| “topic” | Topics +3 |
| “community” | Communities +3 |
| “lost” | Topics +2 |
| “stuck” | Topics +2 |
| “new” | Tools +2 |
| “money” | Products +2 |
| “people” | Communities +2 |

If no keyword matches, use base category weight only.

#### Scoring table

| Category state | Weight |
|---|---:|
| Base category weight | 10 |
| Saved category | 5 |
| Interesting category | 7 |
| Not-for-me category | 3 |

Rule: saved categories appear less often, not more.

#### Draw rule

1. Compute each category’s weight using the keyword map and scoring table.
2. Draw 5 cards from the hardcoded deck.
3. Do not repeat a category more than twice in a row.
4. If no eligible category remains, reset the row constraint and continue drawing.
5. Store reactions in localStorage only.

## What to build first

Build a single static HTML page with:

- One input box for a vague prompt.
- A “Surprise me” button.
- A list of 5 discovery cards.
- Each card shows title, short description, category, and why it is unexpected.
- Buttons: interesting, not for me, save.
- A simple local state that stores recent reactions in localStorage.
- The hardcoded deck, keyword map, scoring table, and draw rule above.

This is a static page only. No server, no backend, no accounts/login, no payments, no chatbot, no database, no external feeds, no multi-user features, no mobile app. Browser localStorage is the only persistence.

## What NOT to build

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
- Payments
- Chatbot
- External feeds
- Multi-user features

## Monetization

- Buyer: Maya, a named Den member and independent consultant in Austin; primary model is a $5/mo subscription pilot.
- Price: $5/mo (proposal, unverified).
- What paying adds beyond the free page: the free page already contains the full 20-card hardcoded deck; the paid pilot adds a manually delivered weekly static card-set file (CSV/JSON) that can be loaded locally into the page and saved in localStorage, plus a local saved-list export.
- First paid test: Maya pays $5 outside the static page for a 30-day pilot by Dec 21, 2026, in exchange for the weekly static card-set file and local saved-list export.

## Distribution

First channel: D’Vaughn’s Threads/X bot. First named customer/community: the Den, D’Vaughn’s inner circle, as pilot users.

## Success check

Maya signs a $5/mo pilot agreement within 30 days, with payment handled outside the static page. Usage counts are secondary.
