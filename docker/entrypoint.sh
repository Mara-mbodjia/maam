#!/bin/sh
# Démarrage du conteneur PHP : attente de la base, migrations, contenu initial, caches.
set -e
cd /var/www/html

if [ "$1" = "php-fpm" ] && [ -z "${APP_KEY:-}" ]; then
    echo 'ERREUR : APP_KEY est vide. Générez-la avec : echo "base64:$(openssl rand -base64 32)"' >&2
    exit 1
fi

# Dossiers du volume « storage » (vide au premier lancement)
mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
         storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "$1" = "php-fpm" ]; then
    echo "Attente de PostgreSQL ($DB_HOST:${DB_PORT:-5432})…"
    i=0
    until pg_isready -h "$DB_HOST" -p "${DB_PORT:-5432}" -U "$DB_USERNAME" -q; do
        i=$((i + 1))
        [ "$i" -ge 60 ] && { echo "PostgreSQL injoignable" >&2; exit 1; }
        sleep 2
    done

    php artisan migrate --force
    # Contenu initial (textes officiels, services, photos) : idempotent, ne remplace rien d'existant
    php artisan db:seed --force
    chown -R www-data:www-data storage

    php artisan optimize
    php artisan filament:optimize || true
fi

exec "$@"
