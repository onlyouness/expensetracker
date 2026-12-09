FROM dunglas/frankenphp:1-php8.4-alpine AS base
RUN install-php-extensions pdo_pgsql bcmath opcache \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /app

FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV APP_ENV=prod
COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress
COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative \
 && composer dump-env prod \
 && php bin/console cache:warmup

FROM base
ENV APP_ENV=prod SERVER_NAME=:8080
RUN chown -R www-data:www-data /config/caddy /data/caddy
# TODO 4: copy /app from the build stage into /app, owned by www-data
#         (your blog: COPY --from=builder --chown=node:node …)
COPY --from=build --chown=www-data:www-data /app/ ./
# TODO 5: switch to the www-data user          (blog: USER node)
USER www-data
# TODO 6: document the port the server listens on
EXPOSE 8080