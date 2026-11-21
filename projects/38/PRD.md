# PRD — #38 Betting and day-trading hangover recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the sports betting and day trading hangover (a whole generation of young people are addicted to gambling on their phones and blowing up their bank accounts)"

PRD #38: Sports Betting and Day Trading Hangover

Problem
Young people repeatedly gamble on sports or day trade on their phones, lose money, feel shame, then chase losses again. The core problem is not lack of information; it is the emotional hangover after a loss that triggers impulsive decisions.

User
18-30 phone betters and day traders who have recently lost money. They are anxious, impulsive, embarrassed, and looking for a quick reset, not therapy or financial planning.

Monetization
- Buyer: Marcus, 24, college sports bettor who lost $120 on DraftKings last week; secondary buyer: Gamblers Anonymous.
- Price: $9/mo for the cool-down tool (proposal); or $250 pilot fee from Gamblers Anonymous (proposal).
- What paying adds beyond the free page: full logbook, deposit-limit reminders as a due list, weekly review.
- First paid test: Marcus pays $9/mo via an external payment link by Nov 28, 2026, or Gamblers Anonymous funds a $250 pilot by Dec 1, 2026.

Distribution
First channel: D'Vaughn's X/Threads. First named customer/community: Marcus and the College Men's Gaming Discord.

Core loop in 3 steps
1. After a loss, the user logs the amount lost, platform, time, and emotional trigger.
2. The page calculates the “hangover cost” using the hardcoded rules below.
3. The user chooses one boundary action: pause betting/trading for 24 hours, set a deposit limit, cash out, or take a break.

Hardcoded rules (no magic)
Hangover-cost formula:
Hangover cost = loss amount + platform fee + hours spent × hourly value + missed opportunity estimate.
All numbers are user-entered or hardcoded sample values, not predictions.

| Input | Rule | Example |
|---|---|---|
| Loss amount | User enters the actual loss. | $120 |
| Platform fee | Hardcoded map: sports betting $10, crypto $5, stocks $2, options $3. | $10 |
| Hours spent | User enters hours spent. | 3 |
| Hourly value | User enters their own value; if blank, the page uses $25 as the user's selected fallback. | $25 |
| Missed opportunity estimate | User enters $0-$100; default $0. | $50 |

Risk flag rule:
- If localStorage contains 2 or more logged losses within 7 days, show: "High repeat-loss risk".
- Otherwise, show: "No repeat-loss flag".

Cooldown action keyword map:
- anger: 24-hour pause + cash out + copyable commitment
- regret: deposit-limit due list + 24-hour pause
- FOMO: 24-hour pause + no new platform + copyable commitment
- revenge trade: 24-hour pause + log next trigger + copyable commitment

Priority rule:
- If loss amount is $100 or more and the risk flag is true, show: "24-hour pause + deposit-limit due list".
- Otherwise, show: "24-hour pause + copyable commitment".

Hardcoded sample dataset:
- Marcus: loss $120, platform sports betting, hours 3, hourly value $25, missed opportunity $50, emotion anger, 2 losses in 7 days.
- Cost = 120 + 10 + 3 × 25 + 50 = $215.
- Risk flag: High repeat-loss risk.
- Action: 24-hour pause + deposit-limit due list.

What to build first
A single static HTML page with:
- Loss amount input
- Platform selector: sports betting, crypto, stocks, options
- Time of loss
- Emotion selector: anger, regret, FOMO, revenge trade
- Output: total hangover cost
- Suggested cooldown action
- Copyable commitment text
- Browser localStorage is the only persistence.
- No server, no backend, no accounts/login, no payment processing in the page, no chatbot, no database, no real-time market feeds, no multi-user, no mobile app.

What NOT to build
- Real betting or trading integrations
- Odds, signals, or financial advice
- Gamification, streaks, leaderboards
- AI coaching
- Accounts, payment processing in the page, KYC
- Addiction diagnosis
- Social sharing
- Mobile app
- Backend analytics
- Real-time market feeds

Caution
No odds, no signals, no financial advice, no diagnosis. This interrupts one impulsive decision; it does not treat addiction.

Success check
One named user, Marcus, pays $9/mo via an external payment link and completes a 24-hour pause recorded in localStorage, or Gamblers Anonymous funds a $250 pilot. Usage counts are secondary only.
