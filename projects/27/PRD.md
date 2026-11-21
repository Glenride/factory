# PRD — #27 Agents that sit on hold for you

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for agents that sit on hold for you (canceling a gym membership, fighting a medical bill, haggling with your internet provider, aint nobody got time for that)"

PRD outline: Prototype #27 — Hold Agent

Problem: People waste time on phone hold queues for routine service tasks: canceling gym memberships, disputing medical bills, negotiating internet bills. Existing automation is too narrow or requires full integration.

User: Busy consumers who want a low-effort way to delegate annoying phone tasks without giving up control.

Core loop:
1. User describes the task, uploads relevant details, and sets constraints.
2. Agent calls, waits on hold, navigates IVR, and asks for human help when needed.
3. Agent reports outcome, next step, and any required user action.

What to build first: Single HTML page with task form, task status panel, simulated call transcript, hold timer, and “needs user” alert. Include canned scenarios: gym cancellation, medical bill dispute, internet bill haggle. Show agent actions: dialing, waiting, speaking, escalation.

What NOT to build: Real phone integration, live IVR navigation, payment processing, account access, multi-agent orchestration, mobile app, auth, billing, CRM, voice synthesis, real call recording, complex compliance.

Success check: User can submit a task, watch a believable simulated hold-and-call flow, receive a clear outcome, and understand what the agent did without needing to call themselves.
