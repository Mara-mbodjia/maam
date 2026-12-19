#!/bin/bash
# Mise en service sur l'hébergement cPanel (exécuté par GitHub Actions après l'envoi des fichiers).
# Variables : APP_DIR (ex. maam_app), DOCROOT (ex. public_html), PHP_BIN (facultatif)
set -euo pipefail

APP="$HOME/${APP_DIR:-maam_app}"
WEB="$HOME/${DOCROOT:-public_html}"
cd "$APP"

# --- PHP 8.3+ en ligne de commande ---
php_ok() { [ -x "$1" ] || command -v "$1" >/dev/null 2>&1 || return 1; "$1" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' 2>/dev/null; }
if [ -z "${PHP_BIN:-}" ]; then
    for c in /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php \
             /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php php84 php83 php; do
        if php_ok "$c"; then PHP_BIN="$c"; break; fi
    done
fi
[ -n "${PHP_BIN:-}" ] && php_ok "$PHP_BIN" || { echo "ERREUR : PHP 8.3 ou plus introuvable en ligne de commande (définir la variable PHP_BIN)." >&2; exit 1; }
echo "PHP : $PHP_BIN ($("$PHP_BIN" -r 'echo PHP_VERSION;'))"
for ext in intl gd zip exif fileinfo pdo_mysql mbstring openssl; do
    "$PHP_BIN" -r "exit(extension_loaded('$ext') ? 0 : 1);" || echo "ATTENTION : extension PHP « $ext » absente (cPanel > Sélectionner la version de PHP)."
done
art() { "$PHP_BIN" artisan "$@"; }

# --- Dossiers persistants ---
mkdir -p storage/app/public storage/app/private storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
chmod -R u+rwX,go-w storage bootstrap/cache
chmod 600 .env

if ! grep -qE '^APP_KEY=.+' .env; then
    echo "ERREUR : APP_KEY vide dans .env" >&2
    exit 1
fi

# --- Racine web -> dossier public de l'application ---
if [ ! -L "$WEB" ]; then
    if [ -d "$WEB" ]; then
        SAUVEGARDE="$WEB.avant-maam-$(date +%Y%m%d%H%M%S)"
        # Blocs écrits par cPanel (version PHP 8.3, journal d'erreurs) : repris dans le nouveau .htaccess
        if grep -q "cPanel-generated" "$WEB/.htaccess" 2>/dev/null; then
            sed -n -e '/# BEGIN cPanel-generated php ini directives/,/# END cPanel-generated php ini directives/p' \
                   -e '/# php -- BEGIN cPanel-generated handler/,/# php -- END cPanel-generated handler/p' \
                   "$WEB/.htaccess" > "$HOME/.maam-php-handler"
        fi
        mv "$WEB" "$SAUVEGARDE"
        echo "Ancien $WEB déplacé dans $SAUVEGARDE"
        # Conserver les validations de certificat et cgi-bin de cPanel
        [ -d "$SAUVEGARDE/.well-known" ] && cp -a "$SAUVEGARDE/.well-known" public/ || true
    fi
    ln -s "$APP/public" "$WEB"
    echo "$WEB pointe maintenant vers $APP/public"
fi

# --- Réglages PHP écrits par cPanel dans .htaccess (préservés entre deux déploiements) ---
if [ -s "$HOME/.maam-php-handler" ] && ! grep -q "cPanel-generated" public/.htaccess; then
    { cat "$HOME/.maam-php-handler"; echo; cat public/.htaccess; } > public/.htaccess.tmp && mv public/.htaccess.tmp public/.htaccess
    echo "Réglages PHP de cPanel repris dans public/.htaccess"
fi

# --- Mise à jour Laravel ---
art down --retry=15 || true
trap 'echo "ERREUR pendant la mise à jour : remise en ligne du site" >&2; "$PHP_BIN" artisan up || true' ERR
art config:clear
art route:clear
art view:clear
art event:clear
art clear-compiled
art package:discover --ansi
art migrate --force
art cache:clear || true
art db:seed --force
[ -L public/storage ] || art storage:link
art optimize
art filament:optimize || true
art up

echo "Déploiement terminé : $(date '+%d/%m/%Y %H:%M')"
