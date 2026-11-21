# PRD — #27 Agents that sit on hold for you

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for agents that sit on hold for you (canceling a gym membership, fighting a medical bill, haggling with your internet provider, aint nobody got time for that)"

PRD outline: Prototype #27 — Hold Agent

Problem: People waste time on phone hold queues for routine service tasks: canceling gym memberships, disputing medical bills, negotiating internet bills. Existing automation is too narrow or requires full integration.

User: Maya, 34, remote support manager in Austin, who has been postponing a gym cancellation for three months and would pay $5 to avoid calling. Busy consumers who want a low-effort way to delegate annoying phone tasks without giving up control.

Monetization
- Buyer: Maya, 34, remote support manager in Austin, with a recurring gym cancellation task she keeps postponing.
- Price: $5 per completed call (proposal, unverified); $19/mo for up to 3 calls (proposal, unverified).
- What paying adds beyond the free page: a real human agent makes the real call outside the browser and returns a written outcome, receipt, or next-step checklist.
- First paid test: Maya pays $5 for a real gym cancellation call, with outcome delivered by Dec 1, 2026.

Distribution: First channel: his X/Threads via the bot; first named customer/community: Maya, a busy Austin consumer, with the Den as the first community to test canned scenarios.

Core loop:
1. User describes the task, uploads relevant details, and sets constraints. File uploads are local preview only. Nothing leaves the browser.
2. The page selects a hardcoded simulated transcript from the scenario keyword map below. No real call, no live IVR, no backend.
3. The page displays outcome, next step, and needs-user alert using the rule table below.

Hardcoded scenario dataset written into the page:
```js
const scenarios = [
  {
    id: "gym",
    keywords: ["gym", "cancel", "membership"],
    hold_seconds: 187,
    transcript: [
      "Dialing gym support line",
      "On hold 3:07",
      "IVR option 2 selected",
      "Agent says cancellation confirmed",
      "Outcome: cancellation confirmed",
      "Needs user: none"
    ],
    outcome: "cancellation confirmed",
    needs_user: false
  },
  {
    id: "medical",
    keywords: ["medical", "bill", "dispute"],
    hold_seconds: 340,
    transcript: [
      "Dialing medical billing line",
      "On hold 5:40",
      "Escalation to billing specialist",
      "Agent asks for bill number",
      "Outcome: dispute opened",
      "Needs user: upload bill"
    ],
    outcome: "dispute opened",
    needs_user: true
  },
  {
    id: "internet",
    keywords: ["internet", "provider", "haggle"],
    hold_seconds: 245,
    transcript: [
      "Dialing internet provider line",
      "On hold 4:05",
      "Agent asks for lower rate",
      "Provider offers $10 discount",
      "Outcome: offer received",
      "Needs user: approve offer"
    ],
    outcome: "offer received",
    needs_user: true
  }
];
```

Keyword map:
| User keyword | Scenario | Hold timer | Outcome | Needs-user alert |
|---|---|---:|---|---|
| gym, cancel, membership | Gym cancellation | 187 seconds | Cancellation confirmed | No |
| medical, bill, dispute | Medical bill dispute | 340 seconds | Dispute opened | Yes: upload bill |
| internet, provider, haggle | Internet bill haggle | 245 seconds | Offer received | Yes: approve offer |

Needs-user alert rule:
| Transcript contains | Rule | Alert shown |
|---|---|---|
| "escalation" | Show needs-user alert | Yes |
| "needs user" | Show needs-user alert | Yes |
| "offer" and user constraint is below offer | Show approve/reject prompt | Yes |
| "confirmed" | Show outcome only | No |

What to build first: Single HTML page with task form, task status panel, simulated call transcript, hold timer, and “needs user” alert. Include canned scenarios: gym cancellation, medical bill dispute, internet bill haggle. Show agent actions: dialing, waiting, speaking, escalation. Use hardcoded scenario dataset above. Use localStorage for saved task state only. File uploads are local preview only. Nothing leaves the browser.

What NOT to build: Real phone integration, live IVR navigation, payment processing, account access, multi-agent orchestration, mobile app, auth, billing, CRM, voice synthesis, real call recording, complex compliance. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

Success check: Maya signs a pilot and pays $5 for a real gym cancellation call and receives a clear outcome without calling herself. Secondary usage counts: task submissions, simulated transcript views, and saved localStorage tasks.
