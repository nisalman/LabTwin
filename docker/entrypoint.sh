#!/bin/sh
set -e
cd /var/www/html

mkdir -p storage/app storage/logs storage/framework/cache/data storage/framework/sessions \
    storage/framework/views public/uploads/instruments public/uploads/profile public/uploads/impressum

# Without an APP_KEY from outside, create one and keep it in the storage volume.
if [ -z "$APP_KEY" ]; then
    [ -s storage/app/app.key ] || php artisan key:generate --show > storage/app/app.key
    chmod 600 storage/app/app.key
    APP_KEY=$(cat storage/app/app.key)
    export APP_KEY
fi

if [ "$DB_CONNECTION" = "sqlite" ]; then
    touch "$DB_DATABASE"
fi
php artisan migrate --force

# Sample data goes only into an empty database.
if [ "$SEED_DEMO" = "true" ]; then
    users=$(php artisan tinker --execute='echo App\Models\User::count();' | tr -dc '0-9')
    if [ "$users" = "0" ]; then
        php artisan db:seed --force
    fi
fi

php artisan optimize
chown -R www-data:www-data storage bootstrap/cache public/uploads
exec "$@"
