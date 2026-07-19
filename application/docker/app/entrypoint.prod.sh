#!/bin/sh
set -eu

mkdir -p /var/www/html/var/cache /var/www/html/var/log /var/www/html/var/sessions
chown -R www-data:www-data /var/www/html/var
chmod -R ug+rwX /var/www/html/var

# Préchauffage cache production. Une erreur empêche le démarrage.
if [ "${APP_ENV:-}" = "prod" ] && [ "${APP_DEBUG:-0}" = "0" ]; then
  php bin/console cache:warmup --env=prod --no-debug
fi

exec docker-php-entrypoint "$@"
