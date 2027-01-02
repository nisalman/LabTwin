# PHP with the extensions LabTwin needs
FROM php:8.4-apache AS base
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev unzip \
    && docker-php-ext-install gd pdo_mysql opcache \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html

# PHP packages and the Vue frontend. The frontend build runs artisan to read
# the routes, so it needs PHP and the Composer packages as well as Node.
FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=node:22-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
ENV COMPOSER_ALLOW_SUPERUSER=1
# The sample data needs Faker, which is a development package.
ARG INSTALL_DEV=false
COPY composer.json composer.lock ./
RUN if [ "$INSTALL_DEV" = "true" ]; then dev=; else dev=--no-dev; fi; \
    composer install $dev --no-scripts --no-autoloader --no-interaction --prefer-dist
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
RUN if [ "$INSTALL_DEV" = "true" ]; then dev=; else dev=--no-dev; fi; \
    composer dump-autoload $dev --optimize \
    && npm run build \
    && rm -rf node_modules

FROM base
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/labtwin-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/labtwin-entrypoint
COPY --from=build /var/www/html ./
EXPOSE 80
HEALTHCHECK --interval=10s --timeout=5s --start-period=60s CMD curl -fsS http://127.0.0.1/up >/dev/null || exit 1
ENTRYPOINT ["sh", "/usr/local/bin/labtwin-entrypoint"]
CMD ["apache2-foreground"]
