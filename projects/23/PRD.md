# PRD — #23 Caregiving support for families

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the caregiving wave. The population is aging fast, tens of millions are caring for parents, and the whole burden is landing on families with no support."

Problem:  
The caregiving wave is overwhelming families. Aging parents need help with health, medications, appointments, household tasks, finances, and emotional support, but most caregivers have no system, no coordination, and no visibility into what is actually needed.

User:  
Maya Rivera, 42, a project manager caring for her 78-year-old mother after a fall. She is stretched between work, her own family, and caregiving. She loses sleep and work hours because medication, appointments, and household tasks are scattered across texts, notes, and memory. She would pay $12/mo to keep one family dashboard that shows what is overdue, assigned, and due today.

Core loop in 3 steps:  
1. Capture care needs: add tasks, medications, appointments, and care notes in one place.  
2. One device dashboard. Tasks are assigned by name in a text field (e.g. "Sarah — Tuesday"), saved to localStorage. A "copy summary" button produces a plain-text summary a family member can be sent. No one else can log in.  
3. Track gaps: show what is done, overdue, or missing, and surface the next action using the hardcoded rules below.

Explicit rules (no magic):  
- Due status rule:  
  | Condition | Display |
  |---|---|
  | due_date < today | Overdue, shown in red |
  | due_date = today | Due today, shown in amber |
  | due_date > today | Upcoming, shown in green |
  | status = done | Hidden from overdue list, shown in completed list |

- Next action scoring rule:  
  | Signal | Score |
  |---|---:|
  | Overdue | +10 |
  | Due today | +5 |
  | Medication task | +4 |
  | Appointment task | +3 |
  | Household or financial task | +2 |
  | Assigned to a named helper | +1 |
  | Unassigned | +0 |

  The page shows the task with the highest score. If scores tie, the task with the earliest due date is shown first. If no tasks exist, the page shows: "No next action yet."

- Category keyword map:  
  | Category | Keywords that classify a task |
  |---|---|
  | Medication | meds, pill, dose, prescription, refill |
  | Appointment | doctor, clinic, follow-up, dentist, hospital |
  | Household | cleaning, groceries, laundry, bills, repairs |
  | Finances | insurance, taxes, benefits, bills, payments |
  | Emotional support | call, visit, check-in, talk, support |

- Hardcoded sample dataset written into the page:  
  | Task | Category | Due date | Assigned to | Status |
  |---|---|---|---|---|
  | Refill lisinopril | Medication | 2026-11-21 | Sarah | Overdue |
  | Cardiology follow-up | Appointment | 2026-11-22 | Maya | Due today |
  | Grocery run | Household | 2026-11-24 | David | Upcoming |
  | Call mother once | Emotional support | 2026-11-21 | None | Due today |
  | Pay water bill | Finances | 2026-11-20 | Sarah | Overdue |

- Copy summary rule:  
  The "copy summary" button creates plain text in this format:  
  "Care summary for [parent name]: Overdue: [task list]. Due today: [task list]. Assigned: [name — task]. Next action: [highest-scoring task]."

What to build first:  
A single static HTML page caregiver dashboard with:  
- Parent profile  
- Care checklist  
- Task list with due dates  
- Medication and appointment due list: overdue items shown in red, due today in amber  
- Simple “done / overdue / assigned” status  
- Copy summary button; no share link, no multi-user login, no reminders  
- Browser localStorage on one device is the only persistence  
- Hardcoded sample dataset for medication schedule and appointment log shown above  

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
- Server, backend, database, live data, multi-user accounts, login, payments, reminders, notifications, peer benchmarks, or any feature requiring another person to log in  

Monetization:  
- Buyer: Maya Rivera, 42, adult child caring for her aging mother and coordinating tasks with siblings and helpers.  
- Price: $12/mo family plan (proposal) or $99 one-time setup.  
- What paying adds beyond the free page: the free page is a static demo with sample data; the paid version is the editable static dashboard with medication schedule, appointment log, assigned names, due list, and copy summary. Payment is handled outside the page by manual invoice.  
- First paid test: Maya Rivera’s family pays $12/mo via manual invoice for the editable dashboard by Dec 15, 2026.  

Distribution:  
First channel: caregiver communities and his own audience; first named community: Caregiver Circle Facebook group.  

Success check:  
Maya Rivera’s family pays $12/mo and uses the dashboard twice in 7 days. Usage counts are secondary only.
