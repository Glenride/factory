# PRD — #18 Small private invite-only rooms

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for small private rooms (the public internet feels like an ad and a bot farm, all the good conversations and deals are moving into small invite-only groups)"

Open question: none. The idea is viable as a real app if scope is narrowed to host-managed private rooms with WorkOS sign-in, Stripe billing, and shared Postgres persistence.

## Decided stack
- Backend: factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- Auth: shared Albert Pass WorkOS application; this app registers only its own callback/redirect URL under Albert Pass.
- Billing: Stripe stays per app, using its own Stripe products, prices, and webhook secret through the starter kit.
- Database: one shared Postgres database hosted on the iMac; app tables are namespaced `den_rooms_`.
- Connection: app connects to the shared iMac database via env config; disconnecting env config stops the app pointing at the database but does not lose the app.
- Hosting: live URL per app served live from the iMac by the factory Laravel starter kit.
- Frontend: Laravel Blade views and Tailwind CSS from the starter kit theme config.

## App pages
- Landing: explains the product, shows the seed demo room title/description/invite code, and provides Sign in with WorkOS, Join demo room, and Create room buttons.
- Landing demo room card: displays seed room title, description, and invite code; Join demo room button opens Join room with `DEN-DEALS-2026`.
- Landing buttons: Sign in redirects to WorkOS; Join demo room opens Join room with `DEN-DEALS-2026`; Create room redirects to Billing if the user has no active Stripe subscription.
- Sign-in: WorkOS sign-in page through the shared Albert Pass WorkOS application; after successful auth, redirects to Dashboard/home.
- Dashboard/home: lists rooms the user hosts or joined, shows recent posts, provides Join room form, Create room button for subscribed hosts, and links to Room feed, Room settings, Billing, and Account settings.
- Dashboard recent posts: shows the latest 5 posts from rooms the user is a member of; clicking a post opens Room feed.
- Join room: accepts an invite code, validates it against `den_rooms_invites`, adds the signed-in user to `den_rooms_members` if the room is active, then redirects to Room feed.
- Join room errors: invalid code shows "Invite code not found"; inactive room shows "Room is not active"; duplicate membership shows "You are already in this room".
- Room feed: displays posts and replies from the shared database; provides post form fields title, body, deal price, deal link; Reply button opens reply form; Copy invite code copies active invite code; Leave room removes membership; Settings link opens Room settings.
- Room feed post fields: title and body are required; deal price is optional numeric text; deal link is optional URL; submit inserts a row into `den_rooms_posts` and refreshes the feed.
- Room feed reply fields: body is required; submit inserts a row into `den_rooms_replies` and displays the reply under the post.
- Room feed invite copy: Copy invite code reads the active invite code from `den_rooms_invites` and copies it to the browser clipboard.
- Room feed leave: Leave room removes the signed-in user from `den_rooms_members` and redirects to Dashboard.
- Room settings: host can edit title, description, invite code, max members, allow deals, and delete room; Save updates `den_rooms_rooms` and `den_rooms_rules`; Delete soft-deletes the room and disables invite links.
- Room settings fields: title, description, invite code, max members, allow deals checkbox, delete room button; all fields write to the shared database.
- Billing: shows plan status, Stripe subscription status, Subscribe $9/mo button, Cancel button, Retry payment button, and invoice list; Subscribe creates or activates a room; Cancel sets room status inactive; Retry opens Stripe portal.
- Billing fields: plan name, price, next due date, subscription status, room status; buttons call Stripe APIs through the starter kit.
- Account settings: shows WorkOS profile name/email, sign-out button, app status, and connected database status; sign-out clears the WorkOS session.
- Account settings fields: name, email, sign out, app status, database status; status values are read from env config and database connectivity.

## Page flow
- Visitor: Landing -> Sign in -> Dashboard.
- Free member: Dashboard -> Join room -> Room feed -> post/reply.
- Host: Landing -> Sign in -> Billing -> Subscribe -> Dashboard -> Create room -> Room settings -> invite members.
- Returning member: Dashboard -> Room feed -> reply to posts.
- Host management: Room feed -> Room settings -> edit rules -> save.
- Billing management: Billing -> subscribe/cancel/retry -> status updates in `den_rooms_billing`.
- Database failure: Account settings shows database status as disconnected; room pages show an error and do not write to the shared database.

## Data model
- All app tables live in the shared iMac-hosted Postgres database, namespaced by app: `den_rooms_`.
- There is no per-app database.
- The app connects to the shared database via env config and can be disconnected from it without losing the app itself.
- `den_rooms_users` stores WorkOS user records: `id`, `workos_user_id`, `email`, `name`, `created_at`.
- `den_rooms_rooms` stores rooms: `id`, `host_user_id`, `title`, `description`, `invite_code`, `status`, `created_at`, `updated_at`.
- `den_rooms_members` stores membership: `id`, `room_id`, `user_id`, `role`, `joined_at`.
- `den_rooms_posts` stores posts: `id`, `room_id`, `author_user_id`, `title`, `body`, `deal_price`, `deal_link`, `created_at`.
- `den_rooms_replies` stores replies: `id`, `post_id`, `author_user_id`, `body`, `created_at`.
- `den_rooms_invites` stores invite codes: `id`, `room_id`, `code`, `expires_at`, `created_by_user_id`, `created_at`.
- `den_rooms_rules` stores room rules: `id`, `room_id`, `rule_key`, `rule_value`.
- `den_rooms_billing` stores app billing state: `id`, `room_id`, `stripe_subscription_id`, `plan`, `status`, `next_due_at`, `created_at`.
- Shared database stores rooms, members, posts, replies, invites, rules, billing status, and WorkOS user records.
- Browser stores only WorkOS session cookie, CSRF token, and transient UI state; no posts, replies, rooms, or invite codes are stored only in localStorage.
- Day-one seed data ships with one demo room, one invite code, five sample posts, and default rules.

## Data model constraints
- `den_rooms_users.workos_user_id` is unique.
- `den_rooms_rooms.invite_code` is unique per room.
- `den_rooms_rooms.status` is one of `active`, `inactive`, or `past_due`.
- `den_rooms_members.role` is one of `host` or `member`.
- `den_rooms_posts.room_id` references `den_rooms_rooms.id`.
- `den_rooms_replies.post_id` references `den_rooms_posts.id`.
- `den_rooms_invites.room_id` references `den_rooms_rooms.id`.
- `den_rooms_rules.room_id` references `den_rooms_rooms.id`.
- `den_rooms_billing.room_id` references `den_rooms_rooms.id`.
- `deal_price` is nullable text; `deal_link` is nullable URL.
- `expires_at` is nullable; null means invite code does not expire.

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Callback URL: `https://quiet-den.example.com/auth/callback`.
- Redirect URL: `https://quiet-den.example.com/dashboard`.
- Visitor: can view Landing only; cannot open a room feed without signing in and a valid invite code.
- Signed-in free user: can join an active room via invite code, view posts/replies, add a post, reply to a post, copy invite code, and leave the room.
- Paying user: as host, can create a room, manage room settings, generate invite codes, view billing status, cancel subscription, and retry payment.
- Membership is enforced by `den_rooms_members`; room access is denied if the user is not a member or the room status is inactive.
- Host-only actions are enforced by `den_rooms_members.role = host`.
- WorkOS user IDs are stored as `user_id` in app tables.

## Billing
- Stripe billing is built into the factory Laravel starter kit and is per app.
- Billing plans:
| Plan | Price | Access | Stripe behavior |
|---|---|---|---|
| Free member | $0 | join active room if invited | no subscription |
| Host room | $9/mo | create/manage room | Stripe subscription |
- On subscribe: Stripe creates a subscription, app sets room status to `active`, host can create/manage room, and invite links become usable.
- On cancel: Stripe cancels subscription, app sets room status to `inactive`, members can read but cannot post/reply, invite links are disabled.
- On failed payment: Stripe webhook sets billing status to `past_due`, room becomes read-only, Billing page shows retry.
- Billing status is stored in `den_rooms_billing`; Stripe subscription IDs are kept for webhook reconciliation.
- If a host has multiple rooms, each room has its own Stripe subscription and billing status.

## Hosting
- Each app gets a live URL served live from the iMac by the factory Laravel starter kit.
- Example live URL: `https://quiet-den.example.com`.
- The iMac hosts the Laravel app and the shared Postgres database.
- The app connects to the shared iMac Postgres database through env config.
- Env config includes shared database host, port, database name, username, and password.
- Env config also includes the app URL and WorkOS callback URL; URLs are not hard-coded in app code.
- If the shared database is disconnected, the app remains deployed but cannot read or write app data until env config is restored.

## What the real build adds
- Replaces the static prototype with WorkOS sign-in, Stripe billing, shared Postgres persistence, invite validation, multi-user rooms, room settings, and billing status.
- Adds real create/join/post/reply flows that write to the shared database.
- Adds CSRF-protected Laravel forms for posts, replies, room settings, and billing actions.
- Adds host-only room management and member-only posting.
- Adds Stripe subscription lifecycle handling for subscribe, cancel, and failed payment.
- Adds Stripe webhook handlers through the starter kit for subscription status changes.
- Adds seed data and rule tables so the app starts with a usable demo room and enforceable room rules.
- Adds Laravel migrations for app tables and Laravel controllers/routes for pages.
- Adds WorkOS session handling through the shared Albert Pass application.
- Adds room status checks before posting, replying, or joining.

## Out of scope
- No public discovery, search, or feeds.
- No marketplace, escrow, or deal payment infrastructure.
- No mobile app or desktop app.
- No real-time chat; posts and replies are not live chat.
- No AI assistants, moderation bots, or spam detection beyond basic rules.
- No analytics dashboards.
- No complex roles beyond host and member.
- No multi-room billing beyond per-room Stripe subscriptions.
- No Cloudflare Pages, Workers/Functions, or D1.

## Monetization
- Buyer: a host of a trusted community, specifically a Den host running a private deal-hunting room.
- Price: $9/mo per room.
- What paying adds beyond the free page: a real hosted room with real members, real invite links, and persistent room data.
- First paid test: one Den host pays $9/mo for a real room by December 20, 2026.

## Distribution
- First channel: the Den / Prism audience.
- First named customer or community: a Den host running a private deal-hunting room.

## Success check
- Primary: one named Den host signs a pilot and pays $9/mo for a real room; the app is judged on whether the host says "this feels quieter than the public internet."
- Secondary usage signals: 5 seed posts visible, 1 user-added post stored in the shared database, 1 reply stored in the shared database.

## Explicit rules / seed data
- Seed room title: "Den Deal Room Demo".
- Seed room description: "A small private room for trusted friends and deal hunters to share questions, recommendations, and local deals."
- Seed invite code: `DEN-DEALS-2026`.
- Seed rules:
| Rule | Value |
|---|---|
| require_invite | true |
| allow_deals | true |
| max_members | 50 |
| public_discovery | false |
| reply_enabled | true |

Seed sample posts:
| Sample post | Title | Body | Deal price/link |
|---|---|---|---|
| 1 | "Best local coffee shop for quiet work?" | "Looking for a place with good coffee, low noise, and no laptop ban." | none |
| 2 | "Deal: used kayak for $180" | "Nearby seller has a used kayak for $180. Good for weekend fishing." | `https://example.com/kayak` |
| 3 | "Recommendation: small private Discord alternative?" | "What tools feel quieter than public feeds for trusted groups?" | none |
| 4 | "Question: who has a spare projector?" | "Need one for a small private meeting this week." | none |
| 5 | "Deal: $120 for a used bike rack" | "Seller is local and can meet at a public parking lot." | `https://example.com/bike-rack` |

Real app rules:
- A post form submits title, body, optional deal price, and optional deal link; the app inserts the post into `den_rooms_posts` and displays it in the room feed.
- A reply form submits body; the app inserts the reply into `den_rooms_replies` and displays it under the post.
- An invite code is validated against `den_rooms_invites`; only signed-in users with a valid code can join an active room.
- Only room members can post or reply; non-members cannot view the room feed.
- Deal links are stored as text and displayed as clickable links; no marketplace, escrow, or payment flow is created.

## Preproduction branding: Quiet Den
- App name: Quiet Den.
- Logo/mark direction: a closed door with a small keyhole shaped like a leaf; the mark reads as private, warm, and local.
- Color palette: Deep Moss `#172018`, Warm Cream `#F4E8D8`, Deal Amber `#D97706`, Slate Green `#3F5E4F`.
- Typography pairing: Fraunces for headings, IBM Plex Sans for UI text.
- Voice/tone: calm, private, direct; it speaks like a trusted room host, not a public feed.
