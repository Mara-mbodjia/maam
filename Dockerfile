# syntax=docker/dockerfile:1.7
# MAAM INGÉNIERIE — image de production (Laravel 13 + Filament 5)
#   cible « app » : PHP-FPM 8.4 (code + dépendances)
#   cible « web » : Nginx qui sert les fichiers publics et relaie PHP vers « app »

########## 1. Dépendances PHP ##########
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative --no-scripts

########## 2. Ressources front (Vite + Tailwind) ##########
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --ignore-scripts
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

########## 3. PHP-FPM ##########
FROM php:8.4-fpm-alpine AS app

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql intl gd exif zip bcmath opcache \
    && apk add --no-cache postgresql-client tzdata

ENV TZ=Africa/Dakar
WORKDIR /var/www/html

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-maam.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-maam.conf
COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=vendor /app/vendor ./vendor
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build

# Découverte des paquets + ressources Filament (CSS/JS/polices publiés dans public/)
RUN rm -f .env public/hot public/storage \
    && APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= php artisan package:discover --ansi \
    && APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= php artisan filament:assets \
    && ln -s ../storage/app/public public/storage \
    && rm -rf storage/app/photos-src tests node_modules \
    && chown -R www-data:www-data storage bootstrap/cache public

COPY --chmod=0755 docker/entrypoint.sh /usr/local/bin/maam-entrypoint
ENTRYPOINT ["maam-entrypoint"]
CMD ["php-fpm"]

########## 4. Nginx ##########
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
