#!/bin/sh
# Sauvegarde MAAM INGÉNIERIE : base PostgreSQL + dossier storage (photos, fichiers).
set -eu
cd "$(dirname "$0")/.."

DEST="backups/$(date +%Y-%m-%d_%H%M)"
mkdir -p "$DEST"

docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" --clean --if-exists' | gzip > "$DEST/base.sql.gz"
docker compose exec -T app tar -czf - -C /var/www/html storage/app > "$DEST/storage.tar.gz"

# Conserver 14 jours
find backups -mindepth 1 -maxdepth 1 -type d -mtime +14 -exec rm -rf {} +

echo "Sauvegarde terminée : $DEST"
