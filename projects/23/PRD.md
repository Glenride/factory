# PRD — #23 Caregiving support for families

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the caregiving wave. The population is aging fast, tens of millions are caring for parents, and the whole burden is landing on families with no support."

Problem:
The caregiving wave is overwhelming families. Aging parents need help with health, medications, appointments, household tasks, finances, and emotional support, but most caregivers have no system, no coordination, and no visibility into what is actually needed.

User:
Adult children caring for aging parents, often 35–65, balancing work, family, and caregiving. They are stressed, overloaded, and trying to keep everything from falling apart.

Core loop in 3 steps:
1. Capture care needs: add tasks, medications, appointments, and care notes in one place.
2. Share and assign: let family members or helpers take ownership of specific tasks.
3. Track gaps: show what is done, overdue, or missing, and surface the next action.

What to build first:
A single HTML page caregiver dashboard with:
- Parent profile
- Care checklist
- Task list with due dates
- Medication and appointment reminders
- Simple “done / overdue / assigned” status
- Share link for family members
- Local storage or simple saved state

What NOT to build:
- Full medical records system
- HIPAA compliance
- Insurance or billing features
- Provider integrations
- AI chatbot
- Mobile app
- Marketplace for caregivers
- Complex authentication
- Analytics dashboards
- Legal or regulatory features

Success check:
A caregiver can add 3 real care tasks, mark them complete, see overdue items, share the page with a family member, and feel less mentally overloaded. Prototype succeeds if it reduces confusion, improves task visibility, and gets used again within 7 days.
