#!/bin/sh
# Runs every time the container starts, before the web server.
set -e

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

# Create or update the database tables.
php artisan migrate --force

# First deploy only: fill an empty database with the demo recipes and users.
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    php artisan mealmate:seed-demo
fi

# The commands above ran as root; hand the files back to the web server user.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
