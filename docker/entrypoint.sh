#!/usr/bin/env bash
set -e

cd /var/www/html

touch database/database.sqlite
php artisan migrate --force

# Seed the demo once: only while the install has no hotel row.
if [ "$(php artisan tinker --execute='echo \App\Models\Hotel::query()->count();' 2>/dev/null | tail -1 | tr -d '[:space:]')" = "0" ]; then
    php artisan db:seed --force
fi

php artisan storage:link || true
php artisan config:clear >/dev/null 2>&1 || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
