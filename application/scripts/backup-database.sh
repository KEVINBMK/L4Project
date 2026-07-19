#!/usr/bin/env bash
# Sauvegarde MySQL SYSTRA — aucun mot de passe en dur (variables d’environnement).
set -euo pipefail

MYSQL_HOST="${MYSQL_HOST:-database}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:?MYSQL_USER requis}"
MYSQL_PASSWORD="${MYSQL_PASSWORD:?MYSQL_PASSWORD requis}"
MYSQL_DATABASE="${MYSQL_DATABASE:?MYSQL_DATABASE requis}"
BACKUP_DIR="${BACKUP_DIR:-./var/backups}"
TIMESTAMP="$(date -u +%Y%m%dT%H%M%SZ)"
FILENAME="${MYSQL_DATABASE}_${TIMESTAMP}.sql.gz"
TARGET="${BACKUP_DIR}/${FILENAME}"
TMP_TARGET="${TARGET}.partial"

mkdir -p "${BACKUP_DIR}"

echo "[backup] Démarrage sauvegarde ${MYSQL_DATABASE} → ${TARGET}"

if ! command -v mysqldump >/dev/null 2>&1; then
  echo "[backup] ERREUR : mysqldump introuvable. Exécuter depuis un conteneur MySQL client ou l’hôte outillé." >&2
  exit 1
fi

cleanup_partial() {
  rm -f "${TMP_TARGET}"
}
trap cleanup_partial EXIT

export MYSQL_PWD="${MYSQL_PASSWORD}"
mysqldump \
  --host="${MYSQL_HOST}" \
  --port="${MYSQL_PORT}" \
  --user="${MYSQL_USER}" \
  --single-transaction \
  --routines \
  --triggers \
  --no-tablespaces \
  "${MYSQL_DATABASE}" \
  | gzip -c > "${TMP_TARGET}"
unset MYSQL_PWD

if [ ! -s "${TMP_TARGET}" ]; then
  echo "[backup] ERREUR : fichier vide ou absent." >&2
  exit 1
fi

if ! gzip -t "${TMP_TARGET}"; then
  echo "[backup] ERREUR : archive gzip invalide." >&2
  exit 1
fi

mv "${TMP_TARGET}" "${TARGET}"
trap - EXIT

BYTES="$(wc -c < "${TARGET}" | tr -d ' ')"
echo "[backup] OK — ${TARGET} (${BYTES} octets)"
echo "[backup] Conserver ce fichier hors du dépôt Git. Ne pas committer de dumps réels."
