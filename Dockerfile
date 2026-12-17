FROM php:8.3-apache-bookworm AS runtime
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev unzip ca-certificates \
    && docker-php-ext-install -j2 intl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html
COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
RUN mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar \
    && chown -R www-data:www-data writable

FROM runtime AS build
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
COPY app/ app/
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader \
    && composer check-platform-reqs --no-dev \
    && php -r 'exit(extension_loaded("sqlite3") && extension_loaded("curl") ? 0 : 1);'

FROM runtime
COPY --from=build /var/www/html/vendor/ vendor/
COPY app/ app/
COPY public/ public/
COPY spark ./
EXPOSE 80
