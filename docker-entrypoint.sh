#!/bin/sh
set -eu

cd /var/www/html
mkdir -p writable/cache writable/debugbar writable/logs writable/session writable/uploads
chown -R www-data:www-data writable

su -s /bin/sh www-data -c 'php spark migrate --all'
su -s /bin/sh www-data -c 'php spark db:seed DatabaseSeeder'

exec apache2-foreground
