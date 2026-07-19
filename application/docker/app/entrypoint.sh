#!/bin/sh
set -eu

mkdir -p /var/www/html/var/cache /var/www/html/var/log /var/www/html/var/sessions
chown -R www-data:www-data /var/www/html/var
chmod -R ug+rwX /var/www/html/var

exec docker-php-entrypoint "$@"
