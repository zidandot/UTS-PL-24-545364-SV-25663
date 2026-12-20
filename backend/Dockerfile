FROM composer:2.8.12 AS composer-stage
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-scripts --prefer-dist --optimize-autoloader

FROM dunglas/frankenphp:1.14.2-php8.2.37-alpine AS production-stage

RUN apk update && apk add --no-cache \
    zip \
    unzip \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd

WORKDIR /var/www

COPY --chown=www-data:www-data . .

COPY --from=composer-stage --chown=www-data:www-data /app/vendor ./vendor

RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && mkdir -p /data/caddy /config/caddy \
    && chown -R www-data:www-data /data/caddy /config/caddy

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
