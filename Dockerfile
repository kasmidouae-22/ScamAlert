# Image de base avec PHP 8.3 et FrankenPHP
FROM dunglas/frankenphp:1-php8.3-bookworm AS base

WORKDIR /app

# Activation de la configuration PHP de production
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions \
        pdo_mysql \
        gd \
        intl \
        zip \
        mbstring \
        bcmath \
        opcache

# Étape 1 : Construction des fichiers CSS et JavaScript
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

RUN npm run build

# Étape 2 : Installation des dépendances PHP
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# Étape 3 : Préparation de l'application finale
FROM base AS runtime

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY --from=dependencies /app/vendor ./vendor

COPY . .

# Copie des fichiers frontend générés par Vite
COPY --from=frontend /app/public/build ./public/build

# Préparation des dossiers Laravel et des permissions
RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && chown -R www-data:www-data storage bootstrap/cache

# Configuration de production
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

# Configuration du serveur web
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
