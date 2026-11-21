# PRD — #11 Skin-in-the-game platform

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for skin in the game. The internet is full of free takes and bots. Any platform where people have to put real money, real names, or real work behind what they say wins."

PRD outline: Prototype #11 — Skin in the Game

Problem:
The internet rewards free takes, bots, and low-effort opinions. People can say anything without consequences. A useful platform needs stakes: real names, real money, or real work attached to claims.

User:
A specific user: a Prism / the Den community member, age 25–45, creator, investor, or operator who is tired of anonymous noise and wants a simple way to make public claims with simulated stakes. They are not looking for a social network; they want a credible league where claims are scored by rules.

Core loop in 3 steps:
1. A person posts a claim with identity and stake.
   Example: “I think this product will hit 10k users by June.”
   Stake: simulated points, a public name, or a deliverable.

2. The claim gets a verification path.
   The claimant defines how it will be judged: a metric, a deadline, a public artifact, or a third-party check.

3. The claim is resolved and reputation updates.
   Stakes are simulated points, not money. The page shows the stake, the deadline, and the outcome; no money moves.

Explicit rule for leaderboard updates:
| Outcome | Simulated points |
|---|---:|
| Correct | +100 |
| False | -100 |
| Pending | 0 |
| Unresolved after deadline | -50 |

Leaderboard sorting rule:
1. Highest simulated points first.
2. If tied, more resolved claims first.
3. If still tied, earlier deadline first.
4. If still tied, claim posted earlier first.

Hardcoded sample dataset written into the page:
| Claim | Name | Simulated stake | Deadline | Verification method | Status | Points |
|---|---|---:|---|---|---|---:|
| “This product will hit 10k users by June.” | Naomi | 50 points | June 30 | Public analytics screenshot | Correct | +100 |
| “This creator will publish 12 videos this month.” | D'Vaughn | 30 points | Nov 30 | Public video list | False | -100 |
| “This community will sign 3 pilot members.” | Prism | 40 points | Dec 15 | Signed pilot list | Pending | 0 |

What to build first:
A single static HTML page with:
- Claim form: claim text, name, stake type, simulated stake amount, deadline, verification method.
- Simple leaderboard: claims, simulated stakes, status, outcome, points.
- Browser localStorage only to save claims on one device.
- “Resolve” button to mark a claim as true, false, or pending.
- No login, no payments, no feeds, no server, no backend, no accounts, no chatbot, no database, no live data, no multi-user, no mobile app.
- No magic: the leaderboard uses the hardcoded scoring table above.

What NOT to build:
- Full user accounts.
- Real payment rails.
- Social comments.
- AI bots.
- Moderation tools.
- Mobile app.
- Complex gamification.
- Crypto or token systems.
- Long-term reputation graphs.
- Live data.
- Multi-user collaboration.
- Backend storage.
- Server-side processing.

Monetization:
- Buyer: Prism / the Den community or creator group that wants credible predictions.
- Price: $49/mo per community league (proposal).
- What paying adds beyond the free page: a static HTML league template with hardcoded sample league data, a leaderboard rule, and a monthly resolution report; no live backend.
- First paid test: Prism / the Den pays $49/mo to run a sample league by Dec 15, 2026.

Distribution:
First channel: his X/Threads via the bot only. First named community: Prism / the Den.

Success check:
One named community, Prism / the Den, signs a pilot and pays $49/mo for a static league template; the page contains 5 hardcoded sample claims with simulated stakes and 2 resolved outcomes. Usage counts are secondary only.
