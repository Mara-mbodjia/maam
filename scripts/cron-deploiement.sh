#!/bin/bash
# Tâche cron cPanel (mode de déploiement « ftp ») — à programmer toutes les minutes :
#   * * * * * /bin/bash $HOME/maam_app/scripts/cron-deploiement.sh >/dev/null 2>&1
#
# 1. Sauvegarde le réglage de version PHP que cPanel écrit dans public/.htaccess
#    (pour le remettre après le prochain envoi de fichiers).
# 2. Si GitHub Actions a déposé « .deploiement-demande », lance la mise en service.
set -u

APP="$(cd "$(dirname "$0")/.." && pwd)"
DEMANDE="$APP/.deploiement-demande"
VERROU="$APP/.deploiement-en-cours"
JOURNAL="$APP/storage/logs/deploiement.log"

if grep -q "cPanel-generated" "$APP/public/.htaccess" 2>/dev/null; then
    sed -n -e '/# BEGIN cPanel-generated php ini directives/,/# END cPanel-generated php ini directives/p' -e '/# php -- BEGIN cPanel-generated handler/,/# php -- END cPanel-generated handler/p' \
        "$APP/public/.htaccess" > "$HOME/.maam-php-handler"
fi

[ -f "$DEMANDE" ] || exit 0

# Une seule mise en service à la fois (un verrou de plus de 30 min est considéré comme abandonné)
if [ -f "$VERROU" ] && [ -z "$(find "$VERROU" -mmin +30 2>/dev/null)" ]; then
    exit 0
fi
touch "$VERROU"
trap 'rm -f "$VERROU"' EXIT

mkdir -p "$APP/storage/logs"
DOCROOT='public_html'; PHP_BIN=''; VERSION=''
# shellcheck disable=SC1090
. "$DEMANDE"
rm -f "$DEMANDE"

{
    echo "===== $(date '+%d/%m/%Y %H:%M:%S') — version ${VERSION:-?} ====="
    APP_DIR="${APP#"$HOME"/}" DOCROOT="$DOCROOT" PHP_BIN="$PHP_BIN" bash "$APP/scripts/deploiement-cpanel.sh"
    echo "Code de sortie : $?"
} >> "$JOURNAL" 2>&1
