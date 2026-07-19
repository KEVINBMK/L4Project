# Sauvegarde et restauration MySQL — SYSTRA

## Scripts

| Script | Rôle |
|---|---|
| `application/scripts/backup-database.sh` | Dump compressé horodaté de **une** base (`mysqldump … "$MYSQL_DATABASE"`, sans `--databases`) |
| `application/scripts/restore-database.sh` | Restauration dans **`$MYSQL_DATABASE`** avec confirmation `RESTAURER` et `gzip -t` |

Aucun mot de passe n’est écrit dans les scripts : variables d’environnement uniquement.

Le backup écrit d’abord un fichier `.partial`, valide l’archive gzip, puis renomme — un échec ne laisse pas un dump partiel final.

## Variables

| Variable | Description |
|---|---|
| `MYSQL_HOST` | Hôte (défaut `database`) |
| `MYSQL_PORT` | Port (défaut `3306`) |
| `MYSQL_USER` | Utilisateur |
| `MYSQL_PASSWORD` | Mot de passe |
| `MYSQL_DATABASE` | Nom de la base |
| `BACKUP_DIR` | Répertoire (défaut `./var/backups`, ignoré par Git) |

## Sauvegarde locale (Docker dev)

```bash
cd application
docker compose exec -T database \
  sh -c 'mysqldump -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" --single-transaction --routines --triggers --databases "$MYSQL_DATABASE"' \
  | gzip -c > "var/backups/systra_$(date -u +%Y%m%dT%H%M%SZ).sql.gz"
```

Ou via le script (si `mysqldump` est disponible dans le contexte d’exécution) :

```bash
export MYSQL_USER=... MYSQL_PASSWORD=... MYSQL_DATABASE=systra MYSQL_HOST=127.0.0.1
./scripts/backup-database.sh
```

## Restauration locale (base de test uniquement)

```bash
# Préférer une base de test dédiée, jamais la production par défaut
export MYSQL_DATABASE=systra_restore_test
./scripts/restore-database.sh ./var/backups/systra_YYYYMMDDThhmmssZ.sql.gz
# Confirmer en tapant : RESTAURER
```

Puis :

```bash
php bin/console doctrine:migrations:status
```

## Production

1. Fréquence recommandée : **quotidienne** + avant chaque migration/mise à jour.
2. Conservation : au moins **7 à 30 jours** selon politique locale.
3. Stocker hors du dépôt Git et hors du volume applicatif unique.
4. Tester la restauration périodiquement sur un environnement non critique.
5. Conserver la cohérence avec les migrations Doctrine (schéma = migrations, données = dump).

## Règles

- Ne jamais committer de dump contenant des données réelles.
- Pas de restauration automatique sur la base principale.
- Pas de purge implicite hors contenu du dump.
- Arrêt immédiat en cas d’erreur (`set -euo pipefail`).
