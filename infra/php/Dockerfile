FROM php:8.5.12-fpm-alpine AS php-runtime

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN apk add --no-cache git unzip libpq postgresql-client libzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS postgresql-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql pcntl zip \
    && pecl install redis-6.3.0 \
    && docker-php-ext-enable redis \
    && apk del .build-deps
# FPM normally logs the URI and query string. Keep timings and statuses only.
RUN printf '%s\n' '[www]' 'access.format = "%m %s %d"' > /usr/local/etc/php-fpm.d/zz-private-access.conf
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

FROM php-runtime

COPY service/composer.json service/composer.lock /apps/service/
COPY platform-mock/composer.json platform-mock/composer.lock /apps/platform-mock/
RUN for app in service platform-mock; do \
        composer --working-dir=/apps/$app install --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader || exit 1; \
    done

COPY docs/backend/ /apps/docs/backend/
COPY tools/ /apps/tools/
COPY scripts/check-module-layout.php /apps/scripts/check-module-layout.php
COPY service/ /apps/service/
COPY platform-mock/ /apps/platform-mock/
COPY infra/php/*.php infra/php/*.sh /opt/daily-pass/
RUN set -eu; for app in service platform-mock; do \
        cd "/apps/$app"; \
        mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs; \
        composer dump-autoload --optimize --no-interaction; \
        ln -s "/run/daily-pass/$app/application.env" .env; \
        mkdir -p vendor/pestphp/pest-plugin-mutate/.temp/pest-mutate-cache; \
        chown -R www-data:www-data storage bootstrap/cache vendor/pestphp/pest-plugin-mutate/.temp/pest-mutate-cache; \
    done
