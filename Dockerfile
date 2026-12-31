FROM dunglas/frankenphp:1-php8.4-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_mysql
WORKDIR /app

FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && composer install --no-dev --no-interaction --optimize-autoloader

FROM node:22-bookworm AS assets
WORKDIR /app
COPY --from=dependencies /app .
RUN npm ci && npm run build

FROM base
COPY --from=dependencies /app /app
COPY --from=assets /app/public/build /app/public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache /config/caddy /data/caddy
ENV PORT=80
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]