#!/bin/sh
set -e

mkdir -p \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/storage/app/public

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

if [ ! -e /var/www/html/public/storage ]; then
    php artisan storage:link
fi

if [ "${RUN_MIGRATIONS}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${APP_ENV}" = "production" ]; then
    php artisan optimize
fi

exec /usr/bin/supervisord -c /etc/supervisord.conf
