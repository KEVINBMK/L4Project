#!/usr/bin/env bash
# Restauration MySQL SYSTRA — confirmation obligatoire, aucune purge implicite hors dump.
set -euo pipefail

MYSQL_HOST="${MYSQL_HOST:-database}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:?MYSQL_USER requis}"
MYSQL_PASSWORD="${MYSQL_PASSWORD:?MYSQL_PASSWORD requis}"
MYSQL_DATABASE="${MYSQL_DATABASE:?MYSQL_DATABASE requis}"

DUMP_FILE="${1:-}"
if [ -z "${DUMP_FILE}" ] || [ ! -f "${DUMP_FILE}" ]; then
  echo "Usage : $0 <fichier.sql|fichier.sql.gz>" >&2
  echo "Restaure dans MYSQL_DATABASE=${MYSQL_DATABASE} sur ${MYSQL_HOST}." >&2
  exit 1
fi

echo "[restore] Cible : ${MYSQL_USER}@${MYSQL_HOST}:${MYSQL_PORT}/${MYSQL_DATABASE}"
echo "[restore] Source : ${DUMP_FILE}"
echo "[restore] ATTENTION : cette opération écrase les données de la base cible."
printf "Taper exactement RESTAURER pour confirmer : "
read -r CONFIRM
if [ "${CONFIRM}" != "RESTAURER" ]; then
  echo "[restore] Annulé."
  exit 1
fi

if ! command -v mysql >/dev/null 2>&1; then
  echo "[restore] ERREUR : client mysql introuvable." >&2
  exit 1
fi

if [[ "${DUMP_FILE}" == *.gz ]]; then
  if ! gzip -t "${DUMP_FILE}"; then
    echo "[restore] ERREUR : archive gzip invalide (gzip -t)." >&2
    exit 1
  fi
fi

export MYSQL_PWD="${MYSQL_PASSWORD}"

if [[ "${DUMP_FILE}" == *.gz ]]; then
  gunzip -c "${DUMP_FILE}" | mysql \
    --host="${MYSQL_HOST}" \
    --port="${MYSQL_PORT}" \
    --user="${MYSQL_USER}" \
    "${MYSQL_DATABASE}"
else
  mysql \
    --host="${MYSQL_HOST}" \
    --port="${MYSQL_PORT}" \
    --user="${MYSQL_USER}" \
    "${MYSQL_DATABASE}" \
    < "${DUMP_FILE}"
fi

unset MYSQL_PWD
echo "[restore] OK — base ${MYSQL_DATABASE} restaurée."
echo "[restore] Vérifier ensuite doctrine:migrations:status."
echo "[restore] Les migrations Symfony restent la source de vérité du schéma."
