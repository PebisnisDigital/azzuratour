#!/bin/sh
set -eu
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
: "${APP_KEY:?APP_KEY must be configured and stable}"
: "${DB_HOST:?DB_HOST must be configured}"
attempt=1
until php artisan migrate --force; do
  if [ "$attempt" -ge 5 ]; then
    echo "Migration failed; refusing to start server" >&2
    exit 1
  fi
  attempt=$((attempt+1))
  sleep 3
done
php artisan view:cache
exec php -S "0.0.0.0:${PORT:-8080}" -t public public/index.php
