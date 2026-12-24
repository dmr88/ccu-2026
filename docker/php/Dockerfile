FROM php:8.3-fpm

ARG UID=1000
ARG GID=1000

# Системные пакеты и PHP-расширения: MySQL, GD с WebP (превью изображений), intl, zip, bcmath, pcntl (очереди)
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip curl \
        libzip-dev libicu-dev libpng-dev libjpeg62-turbo-dev libwebp-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd intl zip bcmath pcntl opcache exif \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Node.js 20 для сборки фронтенда через Vite (берём из официального образа node)
COPY --from=node:20-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:20-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s ../lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-interiorhub.ini

# Пользователь с тем же UID/GID, что и на хосте, чтобы файлы в проекте не принадлежали root
RUN groupadd -g "${GID}" app || true \
    && useradd -m -u "${UID}" -g "${GID}" -s /bin/bash app || true

WORKDIR /var/www/html
USER app

CMD ["php-fpm"]
