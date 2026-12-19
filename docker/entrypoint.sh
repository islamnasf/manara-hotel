#!/usr/bin/env bash
set -e

cd /var/www/html

touch database/database.sqlite

# The demo runs on a throwaway SQLite file, so a fresh container rebuilds the
# demo dataset to match the current code. Set HOTEL_DEMO_RESET=false to keep data.
if [ "${HOTEL_DEMO_RESET:-true}" = "true" ]; then
    php artisan migrate:fresh --seed --force
else
    php artisan migrate --force
    if [ "$(php artisan tinker --execute='echo \App\Models\Hotel::query()->count();' 2>/dev/null | tail -1 | tr -d '[:space:]')" = "0" ]; then
        php artisan db:seed --force
    fi
fi

php artisan storage:link || true
php artisan config:clear >/dev/null 2>&1 || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
