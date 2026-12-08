FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev unzip git && docker-php-ext-install mbstring dom pdo_mysql && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN printf 'upload_max_filesize=3M\npost_max_size=5M\n' > /usr/local/etc/php/conf.d/azzura-uploads.ini
WORKDIR /app
COPY . .
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
ENV APP_ENV=production APP_DEBUG=false SESSION_DRIVER=file CACHE_STORE=file LOG_CHANNEL=stderr
CMD ["sh","-c","mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; export APP_KEY=${APP_KEY:-base64:$(php -r 'echo base64_encode(random_bytes(32));')}; if [ -n \"$DB_HOST\" ]; then for attempt in 1 2 3 4 5; do php artisan migrate --force && break; sleep 3; done; fi; exec php -S 0.0.0.0:${PORT:-8080} -t public public/index.php"]
