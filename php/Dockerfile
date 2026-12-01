FROM dunglas/frankenphp:php8.4.27-alpine AS base

# Install PHP extensions
RUN install-php-extensions \
    pdo_mysql \
    opcache \
    intl \
    zip \
    bcmath \
    pcntl \
    redis \
    && rm -rf /tmp/* /var/cache/apk/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache \
    bash \
    curl \
    unzip \
    mariadb-client \
    libcurl

COPY --from=oven/bun:alpine /usr/local/bin/bun /usr/local/bin/bun

WORKDIR /app

ENTRYPOINT []

# ─────────────────────────────────────────
# Dev
# ─────────────────────────────────────────
FROM base AS dev

CMD ["php","artisan","octane:start","--host=0.0.0.0","--port=8000","--watch"]

# ─────────────────────────────────────────
# Prod
# ─────────────────────────────────────────
FROM base AS prod

COPY . .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

RUN bun install \
    && bun run build \
    && rm -rf node_modules

RUN php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

EXPOSE 8000

CMD ["php","artisan","octane:frankenphp","--host=0.0.0.0","--port=8000","--max-requests=550","--caddyfile=Caddyfile"]
