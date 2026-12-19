# Putting MealMate online with Railway

The project includes a `Dockerfile`, so Railway can build and run it without extra setup.
Plan about 30–60 minutes the first time. **Do this at least a week before the presentation**
so there's time to fix surprises.

> Railway's prices and screens change from time to time. If a button below has moved, look for
> the same idea (add database, variables, domain, volume) in their dashboard or docs.

## 1. Put the code on GitHub

1. Create a **private** repository on GitHub (e.g. `mealmate`).
2. In the project folder:
   ```bash
   git remote add origin https://github.com/<your-username>/mealmate.git
   git branch -M main
   git push -u origin main
   ```
   `.env` is never uploaded (it's in `.gitignore`), so your local passwords stay private.

## 2. Create the Railway project

1. Sign in at [railway.com](https://railway.com) with GitHub.
2. **New Project → Deploy from GitHub repo** → choose `mealmate`.
   Railway finds the `Dockerfile` and starts building. The first deploy will fail until the
   variables below are set; that's expected.
3. In the same project: **+ Create → Database → MySQL**.

## 3. Make an app key

On your computer, in the project folder:

```bash
php artisan key:generate --show
```

Copy the whole line it prints (starts with `base64:`).

## 4. Set the variables

Open the **app service** (not MySQL) → **Variables** → **Raw Editor**, and paste this,
filling in the parts in `< >`:

```env
APP_NAME=MealMate
APP_ENV=production
APP_DEBUG=false
APP_KEY=<the base64:... line from step 3>
APP_URL=https://<your-app>.up.railway.app
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_URL=${{MySQL.MYSQL_URL}}

LOG_CHANNEL=stderr
LOG_LEVEL=warning
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

SEED_DEMO_DATA=true
DEMO_PASSWORD=<a private password, 12+ characters; required - seeding is refused without it>

TRUSTED_PROXIES=*
```

- **`TRUSTED_PROXIES=*` is the recommended value on Railway.** It controls which proxy may tell
  Laravel the visitor's real IP and scheme (HTTPS detection and the per-IP rate limits). It is
  read in `config/trustedproxy.php`.
  - `*` trusts only the proxy that connects directly to the app (Railway's edge). Laravel then
    reads `X-Forwarded-For` right to left and stops at the first address that is not trusted,
    so a forged leftmost entry is ignored **as long as Railway's edge appends the real peer
    address** (verify this once, see "Check it on the live site" below).
  - **Unset is NOT safe on Railway.** Nothing can be spoofed, but `$request->ip()` is then
    Railway's edge IP for every visitor, so all anonymous users share one rate-limit bucket.
    One script can lock everyone out of registration and password reset.
  - Don't use `**`: it trusts every hop, so a forged leftmost `X-Forwarded-For` wins.
  - Railway doesn't publish a fixed IP range for its edge, so there is no safe fixed list to
    use. If it ever does (or you move to a host that does), set a comma-separated list of
    IPs/CIDRs instead, for example `TRUSTED_PROXIES=10.0.0.0/8,192.168.0.0/16`.
  - Per-IP limits can't stop a distributed attacker. They are a speed bump, not a wall.

#### Check it on the live site

Do this once after the first deploy (and again if you change hosts). Send 6 `POST
/forgot-password` requests, each with a different **forged leftmost** `X-Forwarded-For`:

```bash
BASE=https://<your-app>.up.railway.app
JAR=$(mktemp)
TOKEN=$(curl -s -c "$JAR" "$BASE/forgot-password" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//')
for i in 1 2 3 4 5 6; do
  curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "request $i: %{http_code}\n" -X POST "$BASE/forgot-password" \
    -H "X-Forwarded-For: 198.51.100.$i" \
    --data-urlencode "_token=$TOKEN" --data-urlencode "email=nobody$i@example.com"
done
```

Use a different email each time, as above: there is also a per-email limit (5 per hour) that
would otherwise cause the `429` for the wrong reason. Requests 1–5 should answer `302`
(redirect back to the form); request 6 must answer **`429`**.

- **`429` on the 6th request:** the forged value was ignored, `*` is safe to keep.
- **No `429` after 6 requests:** Railway's edge isn't appending the real peer, so the
  forged value is being used as the client IP and the limits can be dodged. Don't rely on
  `*` in that case; set an explicit proxy list or put another proxy in front.

- `${{MySQL.MYSQL_URL}}` is filled in by Railway from the MySQL service. If your database
  service has a different name, use that name instead of `MySQL`.
- **`APP_DEBUG=false` matters.** With `true`, error pages show your code and passwords to anyone.
- `SEED_DEMO_DATA=true` adds the demo recipes and users **only when the database is empty**, so
  it's safe to leave on.

- Login cookies are HTTPS-only automatically when `APP_ENV=production`.
- **Password reset emails** are only sent if you add mail settings (`MAIL_MAILER=smtp`, `MAIL_HOST`,
  `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`). Without them the email is only
  written to the log.

### Optional: GitHub login

1. Go to <https://github.com/settings/developers> → **New OAuth App**.
2. Set the homepage to your `APP_URL` and the callback URL to `https://<your-app>.up.railway.app/auth/github/callback`.
3. Add `GITHUB_CLIENT_ID` and `GITHUB_CLIENT_SECRET` to the app's variables and redeploy. The button
   then appears on the login and register pages.

## 5. Get a web address

App service → **Settings → Networking → Generate Domain**. If it asks for a port, use `8080`.
Put that address in `APP_URL` (step 4) if it's different from what you typed.

## 6. Keep uploaded photos

Without this, photos uploaded on the live site disappear on every redeploy.

App service → **Settings → Volumes** (or right-click the service → **Attach volume**) and set the
mount path to:

```
/var/www/html/storage/app/public
```

## 7. Deploy and check

Railway redeploys after variable changes. Open **Deployments → View logs**. A good start looks like:

```
INFO  Running migrations.
...
Demo data added. Log in as admin@mealmate.test ...
```

Then open your domain and log in as `admin@mealmate.test` with your `DEMO_PASSWORD`.

## Updating the live site

Push to GitHub and Railway redeploys automatically:

```bash
git push
```

New migrations run by themselves on start-up. The database and the photo volume are kept.

## If something goes wrong

| What you see | Fix |
|---|---|
| Build fails at `composer install` | Make sure `composer.lock` is committed and pushed |
| **500 error** on every page | Check the logs. Usually `APP_KEY` is missing or the database variables are wrong |
| `SQLSTATE[HY000] [2002] Connection refused` and the log says `Database: mealmate on 127.0.0.1` | `DB_URL` isn't set, so the app looks for MySQL on its own server. In the app's **Variables**, delete `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (copied from your local `.env`) and set `DB_URL` with **+ New Variable → Add Reference → MySQL → `MYSQL_URL`** |
| `SQLSTATE[HY000] [2002]` with a `railway.internal` host | MySQL isn't running yet, or is in a different project/environment. Check the MySQL service shows **Active** |
| Page loads without styling, or links are `http://` | Set `APP_URL` to the `https://` address and redeploy |
| **Can't log in as admin** | Set `DEMO_PASSWORD` (12+ characters, not common words) in the app's Variables and redeploy. On every start the app creates `admin@mealmate.test` if missing and sets its password to `DEMO_PASSWORD`; the log says `Admin ready`. Use the email `admin@mealmate.test` exactly |
| **419 Page Expired** after logging in | `APP_URL` doesn't match the address you're using |
| Photos disappear after a deploy | Attach the volume (step 6) |
| Want to start the demo data again | In the MySQL service's **Data** tab drop all tables (or create a new MySQL service), then redeploy |

## Running commands on the server

Install the [Railway CLI](https://docs.railway.com/guides/cli), then in the project folder:

```bash
railway link            # pick the project once
railway ssh             # opens a shell in the running app
php artisan tinker      # e.g. inside that shell
```
