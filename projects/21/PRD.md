# PRD — #21 Human-made anti-AI premium

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the anti-AI premium (as everything gets generated, human-made and unpolished become status symbols people pay up for)"

PRD outline: Prototype #21 — Anti-AI Premium

Problem:
As AI-generated content becomes cheap and abundant, “human-made” becomes scarce. People will pay for proof of imperfection, effort, context, and unpolished authenticity. The product should turn human-made artifacts into status symbols.

User:
A named first user: Maya, a Den community collector persona, 34, who has just lost trust in AI-generated content and wants to buy one visibly human object to signal taste. She would pay $150 for a one-of-one handmade artifact with provenance.

Core loop in 3 steps:
1. The page contains a hardcoded creator submission sample: the Glenride camel mark by D’Vaughn, pending confirmation. No upload system is built.
2. The page displays a hardcoded human-proof table using the rule below.
3. The page displays a status badge based on the human-proof score.

What to build first:
A single static HTML page that showcases one anti-AI premium artifact.

The page should include:
- A hero artifact: one imperfect human-made item.
- A “human proof” section: visible flaws, process notes, creator context, and why it is not AI-generated.
- A status badge: “Human-made,” “Unpolished,” “Limited,” or “No AI.”
- A simple action: buy, pledge, join waitlist, or request access. The buy/waitlist button is a mock. Clicking it shows a message and logs the interest to localStorage. No money moves.
- A social proof element: hardcoded sample data, such as “3 collectors expressed interest in the sample artifact.”

Hardcoded sample dataset:
| Field | Sample value |
|---|---|
| Artifact | Glenride camel mark |
| Creator | D’Vaughn, pending confirmation |
| Type | Hand-drawn camel mark |
| Visible imperfections | uneven line, ink bleed, margin note |
| Process notes | 12 minutes, three drafts, no templates |
| Scarcity | one-of-one |
| Price | $150 proposal |
| Social proof | 3 collectors expressed interest |

Human-proof scoring rule:
| Signal | Rule | Score |
|---|---|---|
| Visible imperfection | +2 if the sample contains “uneven,” “smudge,” “ink bleed,” or “margin note” | +2 |
| Process notes | +2 if the sample contains “minutes,” “drafts,” or “no templates” | +2 |
| Creator context | +1 if creator name and situation are present | +1 |
| Scarcity | +1 if “one-of-one” appears | +1 |
| AI suspicion | -2 if “AI-generated,” “template,” “stock,” or “auto” appears | -2 |

Status badge rule:
| Score | Badge shown on page |
|---|---|
| 6 or higher | Human-made premium |
| 4 to 5 | Human-made, needs more proof |
| 3 or lower | Not enough proof |

What NOT to build:
- AI detection tools.
- Full marketplace.
- User accounts.
- Upload system.
- Payment integration.
- Analytics dashboard.
- Complex provenance verification.
- Branding polish.
- Anything that makes the product feel more AI-generated than the artifact itself.
- Anything requiring a server, backend, live data, multi-user access, mobile app, chatbot, database, login, or payments. Browser localStorage is the only persistence.

Monetization:
- Buyer: Maya, a Den community collector persona who wants visibly human work.
- Price: $150 for the first artifact, proposal and unverified; alternative 15% commission on artifact sales, proposal and unverified.
- What paying adds beyond the free page: provenance packet with process notes, time spent, creator story, and a displayed “human-made” certificate.
- First paid test: Maya, or another Den community collector, pays $150 outside the static page for the Glenride camel mark artifact within 7 days of the page being published.

Distribution:
First channel: D’Vaughn’s X/Threads via the bot only. First named customer or community: Den community collectors.

Success check:
The prototype succeeds if one named buyer pays $150 for one artifact outside the static page, or one named creator signs a pilot by asking to submit an artifact with a price attached. Usage counts are secondary only.

Measure:
- Time to understand the concept: under 10 seconds, secondary signal only.
- Click-through on buy/waitlist: secondary signal only, measured only as localStorage mock clicks.
- Qualitative reaction: users say they would pay for something similar, secondary signal only.
- Creator interest: at least one creator asks to submit an artifact with a price attached, secondary signal only.

Key insight:
The product is not selling content. It is selling the premium of human origin.
