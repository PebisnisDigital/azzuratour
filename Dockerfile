FROM node:22-alpine AS editor-build
WORKDIR /editor
COPY package.json ./
COPY resources/js/article-editor.js resources/js/article-editor.js
RUN npm install --no-audit --no-fund && npm run build:editor

FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev unzip git imagemagick fonts-dejavu-core && docker-php-ext-install mbstring dom pdo_mysql && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN printf 'upload_max_filesize=3M\npost_max_size=5M\n' > /usr/local/etc/php/conf.d/azzura-uploads.ini
WORKDIR /app
COPY . .
COPY --from=editor-build /editor/public/assets/article-editor.js public/assets/article-editor.js
RUN sh scripts/build-share-thumbnail.sh
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
ENV APP_ENV=production APP_DEBUG=false SESSION_DRIVER=file CACHE_STORE=file LOG_CHANNEL=stderr
COPY --chmod=755 scripts/start-staging.sh /usr/local/bin/azzura-start
CMD ["/usr/local/bin/azzura-start"]
