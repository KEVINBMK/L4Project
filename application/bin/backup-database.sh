#!/usr/bin/env sh
set -eu

BACKUP_DIR="${1:-./var/backups}"
TIMESTAMP="$(date +%Y%m%d-%H%M%S)"
mkdir -p "$BACKUP_DIR"

if [ ! -f .env.local ]; then
  echo "Le fichier .env.local est requis." >&2
  exit 1
fi

set -a
. ./.env.local
set +a

OUTPUT="$BACKUP_DIR/systra-$TIMESTAMP.sql"
docker compose exec -T database sh -c 'mysqldump -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > "$OUTPUT"
echo "Sauvegarde créée : $OUTPUT"
