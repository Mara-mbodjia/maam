#!/bin/sh
# Restauration MAAM INGÉNIERIE depuis un dossier de sauvegarde.
# Usage : ./scripts/restauration.sh backups/AAAA-MM-JJ_HHMM
set -eu
cd "$(dirname "$0")/.."

SRC="${1:?Indiquer le dossier de sauvegarde, ex. backups/2027-01-15_0200}"
[ -f "$SRC/base.sql.gz" ] || { echo "Fichier $SRC/base.sql.gz introuvable" >&2; exit 1; }

printf "La base et les fichiers actuels vont être remplacés par %s. Continuer ? (oui/non) " "$SRC"
read -r reponse
[ "$reponse" = "oui" ] || { echo "Annulé."; exit 0; }

gunzip -c "$SRC/base.sql.gz" | docker compose exec -T db sh -c 'psql -q -U "$POSTGRES_USER" -d "$POSTGRES_DB"'
if [ -f "$SRC/storage.tar.gz" ]; then
    docker compose exec -T app tar -xzf - -C /var/www/html < "$SRC/storage.tar.gz"
    docker compose exec -T app chown -R www-data:www-data storage
fi
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan optimize

echo "Restauration terminée."
