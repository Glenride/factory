# PRD — #32 Trigger-based cold outreach

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for cold outreach that doesn't look like cold outreach. Mass blasting 50,000 people with "Hope this finds you well" is dead lol. Build an agent that watches for one specific trigger like a new VP hire or a broken checkout page, builds a custom teardown on the fly, and sends it before a human SDR even wakes up."

Problem: Cold outreach fails because it is generic, slow, and obvious. Mass blasts with “Hope this finds you well” are ignored. The better approach is a timely, specific, useful artifact triggered by a real event. The prototype cannot monitor, generate, or send anything live; it shows one hardcoded sample trigger, a hardcoded teardown, and a copyable message.

User: Maya, a founder of a Shopify store who just lost checkout sessions because shipping costs appear late in the checkout flow and would pay for a teardown that helps her reply to prospects without sounding like spam.

Core loop:
1. The page displays one hardcoded sample trigger: Acme Checkout Co. has a checkout page that does not show shipping cost before the “Continue to payment” button.
2. The page displays a hardcoded teardown: screenshot description, issue, why it matters, one fix, and estimated impact.
3. The page displays a copyable short message. No monitoring, no sending, no live data.

Explicit rules:

| Trigger type | Rule | Severity score |
|---|---|---:|
| Broken checkout page | Checkout page contains “Continue to payment” but does not contain “shipping cost” or “shipping options” before that button | 8 |
| Missing mobile CTA | Sample mobile screenshot has no visible CTA above the fold | 6 |
| Broken link | Hardcoded sample link is marked as 404 in the sample dataset | 5 |

Keyword map:

| Trigger | Keywords to look for | Missing signal |
|---|---|---|
| Broken checkout page | checkout, shipping, continue to payment | shipping cost, shipping options |
| Missing mobile CTA | mobile, CTA, buy, sign up | visible button above fold |
| Broken link | link, 404, broken | working destination |

Hardcoded sample dataset written into the page:

| Field | Sample value |
|---|---|
| Trigger type | Broken checkout page |
| Company | Acme Checkout Co. |
| URL | https://acmecheckout.example.com/checkout |
| Issue found | Shipping cost appears only after the user clicks “Continue to payment” |
| Evidence | Screenshot description: final checkout screen shows “Continue to payment” but no shipping cost line |
| Why it matters | Unexpected shipping cost causes checkout abandonment |
| Fix | Show shipping cost above “Continue to payment” |
| Estimated impact | +5–10% checkout completion, proposal |
| Recipient | Maya, Acme Checkout Co. founder |

Copyable message template:

```text
Hi Maya,

I noticed Acme Checkout Co. does not show shipping cost before the “Continue to payment” button.

Fix: show shipping cost above the payment button.

Impact: likely reduces checkout abandonment.

Reply if you want the full teardown.
```

What to build first: single HTML page that shows the trigger, target company, teardown, suggested fix, impact, and a copy-message button. Include fields as static sample data: trigger type, company URL, issue found, evidence, fix, impact, recipient name. The recipient email field is sample text only; no sending occurs. The page can save an edited message draft in browser localStorage. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

What NOT to build: CRM integrations, multi-channel campaigns, AI chatbot, dashboards, lead scoring, unlimited triggers, complex personalization, legal/compliance workflows, full email infrastructure, live monitoring, sending, backend, accounts/login, payments, database, live data, multi-user, mobile app.

Monetization
- Buyer: Maya, a founder of a Shopify store with a checkout conversion problem.
- Price: $49/mo per seat, proposal.
- What paying adds beyond the free page: a manually curated trigger list and delivered teardown batch, not automated in the static prototype.
- First paid test: Maya pays $49 for a 10-teardown batch by Friday of the first pilot week.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named community: Gitcoin/Techne audience; first pilot customer: Maya, a founder from D'Vaughn's network.

Success check: Maya signs a pilot and pays $49 for a 10-teardown batch, then books one meeting from it. Secondary: 10 page views and 3 copied messages. Next step after the prototype: manually run trigger monitoring and send teardowns; not part of the static page.
