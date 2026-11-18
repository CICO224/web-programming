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
DEMO_PASSWORD=<a private password for the demo accounts>

TRUSTED_PROXIES=*
```

- `TRUSTED_PROXIES` controls which proxy is allowed to tell Laravel the visitor's real IP
  (used for HTTPS detection and the per-IP rate limits in SEC-04). Railway doesn't publish a
  fixed IP/CIDR for its edge, and has said it isn't guaranteed stable, so there's no safe fixed
  value to put here. `*` matches what the app trusted before this was configurable, works
  reliably, but means a request can hand Laravel any IP it likes via `X-Forwarded-For` — on
  Railway that's an accepted platform limitation, not a fix. Leaving the variable unset trusts
  no proxy, which is safe but makes every visitor behind Railway's edge share one rate-limit
  bucket (its edge IP), so anonymous endpoints like `/register` could lock each other out.
  If Railway later publishes a fixed range, or you move to a host that does, set that
  instead of `*`.

- `${{MySQL.MYSQL_URL}}` is filled in by Railway from the MySQL service. If your database
  service has a different name, use that name instead of `MySQL`.
- **`APP_DEBUG=false` matters.** With `true`, error pages show your code and passwords to anyone.
- `SEED_DEMO_DATA=true` adds the demo recipes and users **only when the database is empty**, so
  it's safe to leave on.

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
