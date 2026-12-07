FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev unzip git && docker-php-ext-install mbstring dom pdo_mysql && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
ENV APP_ENV=production APP_DEBUG=false SESSION_DRIVER=array CACHE_STORE=array LOG_CHANNEL=stderr
CMD ["sh","-c","mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; export APP_KEY=${APP_KEY:-base64:$(php -r 'echo base64_encode(random_bytes(32));')}; exec php -S 0.0.0.0:${PORT:-8080} -t public public/index.php"]
