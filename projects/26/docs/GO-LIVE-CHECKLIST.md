# PlainPage — Go-Live Checklist (public domain + WorkOS sign-in)

Branch: `freebuff/plainpage-26` · Prepared Dec 6, 2026 · Scope: **code, config, checklist. No deploy, no DNS change, no Stripe.**

Every line below uses the same example domain: **`plainpage.yourdomain.com`**.
When you pick the real domain in step (a), substitute it everywhere it appears; nothing in the code hard-codes a host.

Legend: **[OWNER]** = needs a human with the Cloudflare / WorkOS / host login. **[SCRIPT]** = copy-paste command on the host or in a shell.

---

## Do not do in this phase

- **Stripe: NOT in this phase.** No live keys, no products, no webhook endpoint, no checkout test. Billing stays fail-closed (`Billing isn't set up yet.` when keys are absent), and the only price stays **$299** one-time. Do not put `sk_live_...` anywhere.
- No merge to `main`. No DNS record changes from this branch. No deploy from this branch.

---

## (a) Pick the domain — **[OWNER]**

1. Decide the hostname. Use the whole hostname, no trailing slash, no path:
   ```
   plainpage.yourdomain.com
   ```
2. Confirm the root domain (`yourdomain.com`) is already an active zone in the Cloudflare account that owns the tunnel. The tunnel can only create the CNAME in a zone that account controls.
3. Write the chosen hostname down once. It is `APP_URL` in step (d) and the WorkOS redirect host in step (c).

**Value to carry forward:** `plainpage.yourdomain.com`

---

## (b) Cloudflare tunnel ingress + DNS record — **[OWNER]** (commands are **[SCRIPT]** once logged in)

1. Create the tunnel (once per host):
   ```
   cloudflared tunnel create plainpage
   ```
   This prints a tunnel UUID. Note it; the commands below call it `<TUNNEL_UUID>`.

2. Write `/etc/cloudflared/config.yml`:
   ```yaml
   tunnel: <TUNNEL_UUID>
   credentials-file: /etc/cloudflared/<TUNNEL_UUID>.json
   ingress:
     - hostname: plainpage.yourdomain.com
       service: http://127.0.0.1:3000
     - service: http_status:404
   ```
   `http://127.0.0.1:3000` is the app port used in this repo. If the container publishes a different port, confirm it first with `docker port <container>` and put that port here. Keep the final `http_status:404` rule; it is the catch-all.

3. Create the DNS record for the hostname (a proxied CNAME to `<TUNNEL_UUID>.cfargotunnel.com`, created for you):
   ```
   cloudflared tunnel route dns plainpage plainpage.yourdomain.com
   ```
   Do **not** hand-create an A record for this hostname. One CNAME, orange cloud on.

4. Run the tunnel as a service and confirm it is healthy:
   ```
   sudo systemctl enable --now cloudflared
   sudo systemctl status cloudflared --no-pager
   cloudflared tunnel info plainpage
   ```
   Expected: service `active (running)`, and the tunnel lists one active connection.

5. Confirm Cloudflare is terminating TLS for the hostname (SSL/TLS mode **Full**, not Flexible) so the app sees `X-Forwarded-Proto: https`. The app trusts proxy headers already (`trustProxies(at: '*')` in `bootstrap/app.php`).

---

## (c) WorkOS dashboard — redirect URI to add — **[OWNER]**

1. WorkOS Dashboard → **Applications** → **Albert Pass** (the shared application; this app has no WorkOS app of its own) → **Redirects**.
2. Add exactly:
   ```
   https://plainpage.yourdomain.com/authenticate
   ```
   Path is `/authenticate` (route `auth.callback`), not `/auth/callback`.
3. Keep the existing localhost/preview redirect URIs if other environments still use them. WorkOS matches the URI exactly, including scheme and trailing path, so one stray slash breaks sign-in.
4. Copy from that same application:
   - **Client ID**: `client_...` (Configuration → Client ID)
   - **API key**: `sk_...` (API Keys → Secret Key)
   These go into `.env` in step (d), never into a file in this repo.

---

## (d) `.env` values on the host — **[OWNER]** (edit file) / **[SCRIPT]** (restart after)

Edit the host's `.env` (it is git-ignored; never commit it) and set:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://plainpage.yourdomain.com
SESSION_SECURE_COOKIE=true
LOG_LEVEL=warning

WORKOS_CLIENT_ID=client_...
WORKOS_API_KEY=sk_...
WORKOS_REDIRECT_URI=https://plainpage.yourdomain.com/authenticate
```

Notes:
- `APP_URL` is the single source of every absolute URL: sign-in redirects, share links, published-page links, `og:url` / `og:image` / `twitter:image`, and the contact email link. Set it with `https://`; the app then generates https URLs even if the container is reached over http.
- `WORKOS_REDIRECT_URI` must be character-for-character the value added in step (c). Leave it unset only if `APP_URL` is right — the code falls back to `${APP_URL}/authenticate`.
- `APP_DEBUG=false` means failures render the plain error page, never a stack trace.
- `SESSION_SECURE_COOKIE=true` marks the session cookie `Secure`; it is also the automatic default when `APP_URL` starts with `https://`.
- Do not add Stripe values in this phase.

---

## (e) Restart the app container — **[SCRIPT]** (needs host SSH) / **[OWNER]** (if Docker is only reachable from the desktop)

1. Confirm the container name (the commands assume `plainpage`):
   ```
   docker ps --format '{{.Names}}\t{{.Ports}}' | grep -i plainpage
   ```
2. If the restart is the first run of the current migrations, apply them first:
   ```
   docker exec plainpage php artisan migrate --force
   ```
3. Restart so the new `.env` is read:
   ```
   docker restart plainpage
   ```
   If the app is run by Compose instead, use `docker compose up -d --force-recreate app` (from the compose file's directory).
4. A restart reloads env/config only. New code needs the image rebuilt/pulled the way this host normally deploys it — that is outside this checklist.
5. Watch the first requests:
   ```
   docker logs --tail=80 plainpage
   ```
   Expected: no `APP_KEY` errors, no `SQLSTATE` errors, no stack traces.

---

## (f) Verification probes — **[SCRIPT]**

Run all five from any machine with internet access. Replace the page slug with a real published page (the demo data has `bike-repair`).

1. **Landing page is up**
   ```
   curl -sS -o /dev/null -w '%{http_code}\n' https://plainpage.yourdomain.com/
   ```
   Expected: `200`

2. **Health probe**
   ```
   curl -sS https://plainpage.yourdomain.com/health
   ```
   Expected: `{"ok":true}` with HTTP 200 (the route is `GET /health`, no auth, no database).

3. **Sign-in starts and points at the public callback**
   ```
   curl -sSI https://plainpage.yourdomain.com/auth/start | grep -i '^location:'
   ```
   Expected: `302` and a `Location` on `https://api.workos.com/user_management/authorize` containing
   `redirect_uri=https%3A%2F%2Fplainpage.yourdomain.com%2Fauthenticate`.
   Then in a browser open `https://plainpage.yourdomain.com/auth/start`, sign in, and confirm you land on `/dashboard`. Sign out and repeat once.

4. **A published page**
   ```
   curl -sS -o /dev/null -w '%{http_code}\n' https://plainpage.yourdomain.com/p/bike-repair
   ```
   Expected: `200`. Confirm the share tags use the public host:
   ```
   curl -sS https://plainpage.yourdomain.com/p/bike-repair | grep -E 'og:url|og:image|twitter:image'
   ```
   Expected: all three start with `https://plainpage.yourdomain.com/p/bike-repair` (the image ends in `/share-card.png`).

5. **Share card PNG**
   ```
   curl -sSI https://plainpage.yourdomain.com/p/bike-repair/share-card.png | grep -Ei '^HTTP/|^content-type:|^content-length:'
   ```
   Expected: `200`, `content-type: image/png`, non-zero length.

6. **Failure page, not a stack trace** (manual, 1 minute): open
   `https://plainpage.yourdomain.com/authenticate` with no query string.
   Expected: the plain "Sign-in didn't finish" page with HTTP 400. No Whoops/Ignition screen, no stack trace.

---

## If a probe fails

| Probe | First thing to check |
| --- | --- |
| `/` does not answer | Tunnel service status (`systemctl status cloudflared`), then the ingress port in `config.yml` vs `docker port`. |
| `/health` answers 404 | Wrong hostname mapped to a different service, or the container is running old code (rebuild/pull). |
| `/auth/start` 302s to `/login` with "not configured" | `WORKOS_CLIENT_ID` / `WORKOS_API_KEY` missing or blank in the host `.env`. Restart after fixing. |
| WorkOS says redirect URI mismatch | Step (c) value vs `WORKOS_REDIRECT_URI` vs `${APP_URL}/authenticate` must be identical strings. |
| Sign-in returns "That sign-in link is no longer valid." | Session cookie not surviving the round trip: `APP_URL` scheme, `SESSION_SECURE_COOKIE`, or the tunnel not forwarding `X-Forwarded-Proto`. |
| `og:image` shows an old/localhost host | `APP_URL` wrong on the host, or config cached: run `docker exec plainpage php artisan config:clear`. |

---

## Security sweep for public exposure (Dec 6, 2026)

Checked against the code on this branch, with the test suite as evidence where a test covers it.

| Check | Finding | Evidence |
| --- | --- | --- |
| `/admin` for non-admins | **Pass.** A signed-in user without `is_admin` gets a 404, not the owner back end. A guest is redirected to `/login` by the `auth` middleware and sees no admin data. | `AdminController::index()` starts with `abort_unless($request->user()?->is_admin, 404)`; `tests/Feature/AdminBackendTest.php` asserts admin 200 / non-admin 404 / guest redirect. |
| `/admin/login/{token}` when unset | **Pass.** 404s unless `PLAINPAGE_ADMIN_TOKEN_HASH` and `PLAINPAGE_ADMIN_EMAIL` are set, and compares the token hash with `hash_equals`. Token is never stored or committed. | `AdminLoginController::login()`. |
| Debug off in production | **Pass.** `APP_DEBUG` defaults to `false` in `config/app.php`, and `.env.production.example` sets `APP_DEBUG=false` with `APP_ENV=production`. With debug off, the sign-in failure page is plain HTML, never Whoops/Ignition. | `config/app.php`, `.env.production.example`. |
| `.env` never committed | **Pass.** `.env` is git-ignored; `git ls-files` lists only `.env.example`, and no `.env` was ever added in the repository's history. Real WorkOS/Stripe values live only on the host. | `git ls-files \| grep -E '(^\|/)\.env'` → `.env.example`; `git log --all --diff-filter=A -- '*/.env'` → empty. |
| Session cookie flags | **Fixed in code.** `SESSION_SECURE_COOKIE` now defaults to `true` automatically when `APP_URL` starts with `https://` (explicit env value still wins). Cookie is HttpOnly by default, `SameSite=Lax`, and the session payload is encrypted (`SESSION_ENCRYPT=true`). | `config/session.php` (`'secure' => env('SESSION_SECURE_COOKIE', str_starts_with(...))`). |
| WorkOS secret exposure | **Pass.** `WORKOS_API_KEY` is read only server-side for the token exchange; it is never rendered into a page, URL, or log line. State nonce validated with `hash_equals`; denied/bad-state/missing-code/token-failure all return the plain 400 page. | `AuthController::callback()`, `tests/Feature/WorkOsSignInTest.php` (4 tests, `Http::fake`, no live calls). |
| CSRF | **Pass.** Every form carries `@csrf`; the only exempt path is `stripe/webhook`, which rejects unsigned payloads with 403. | `bootstrap/app.php`, `ProviderConfigurationTest`. |
| Unpublished pages | **Pass.** `/p/{slug}` and `/p/{slug}/share-card.png` 404 unless `status = published`. | `PublicPageController`, `ShareCardTest`, `LandingAndAuthTest`. |
| Stripe | **Not in this phase.** No live keys, no products, no webhook endpoint. Billing fails closed when keys are absent. Price stays $299. | `BillingController::billingConfigured()`. |

**Left to the owner (not code):** Cloudflare SSL/TLS mode must be **Full** (not Flexible); `cloudflared` credentials file kept `0600`; host firewall closes the app port to everything except the tunnel; a long random `PLAINPAGE_ADMIN_TOKEN_HASH` if the magic link is used; and a decision on edge rate limiting — the app itself has none on `/plain-check` or `/auth/start`, so Cloudflare rules are the place for it.

**Code-level fixes in this commit:** the https session-cookie default above, and `.env.production.example` (debug off, https `APP_URL`, WorkOS values, no Stripe).
