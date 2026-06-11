# University Portal API — container image
# Works on any container host (Railway, Render, Fly.io, Cloud Run, ...).
FROM php:8.4-cli

# System libraries + PHP extensions (pdo_sqlite for the database).
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Composer (copied from the official image).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install dependencies first so Docker can cache this layer.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

# Copy the application and finish setting up.
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && cp .env.example .env \
    && php artisan key:generate --force \
    && mkdir -p database \
    && touch database/database.sqlite

ENV APP_ENV=production \
    APP_DEBUG=false

EXPOSE 8000

# On boot: build the schema + load sample data, then serve.
# $PORT is supplied by the host (defaults to 8000 locally).
CMD php artisan migrate --force --seed \
    && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
