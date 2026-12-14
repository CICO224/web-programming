#!/bin/sh
# Runs every time the container starts, before the web server.
set -e

# Safety net for "More than one MPM loaded": only Apache's prefork MPM may be on.
for mpm in /etc/apache2/mods-enabled/mpm_*.load; do
    case "$mpm" in
        */mpm_prefork.load) ;;
        *) rm -f "$mpm" "${mpm%.load}.conf" ;;
    esac
done

# Railway tells the app which port to use in $PORT.
PORT="${PORT:-8080}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Uploaded photos live in storage/app/public (mount a volume there to keep them).
mkdir -p storage/app/public/recipes storage/app/public/avatars
chown -R www-data:www-data storage
php artisan storage:link --force >/dev/null 2>&1 || true

# Cache config, routes and views for speed. Done here (not in the Dockerfile)
# because it needs the real environment variables.
php artisan optimize

# Wait for the database (it may still be starting), up to 60 seconds.
tries=0
until php artisan mealmate:check-db; do
    tries=$((tries + 1))
    if [ "$tries" -ge 12 ]; then
        echo "Giving up: the database is unreachable. Check the variables above (see DEPLOYMENT.md)."
        exit 1
    fi
    echo "Waiting for the database... (attempt $tries of 12)"
    sleep 5
done

# Create or update the database tables.
php artisan migrate --force

# First deploy only: fill an empty database with the demo recipes and users.
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    php artisan mealmate:seed-demo
    php artisan mealmate:attach-demo-photos || true
fi

# Keep admin@mealmate.test in step with DEMO_PASSWORD (creates it if missing).
if [ -n "${DEMO_PASSWORD:-}" ]; then
    php artisan mealmate:sync-admin || echo "Admin account not updated (see the message above)."
fi

# The commands above ran as root; hand the files back to the web server user.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
