#!/bin/sh
set -e

cd /var/www/html

# Hanya container web (apache) yang menyiapkan aplikasi.
# Container queue langsung menjalankan perintahnya.
if [ "$1" = "apache2-foreground" ]; then
    php artisan package:discover --ansi

    # tunggu database siap menerima koneksi
    until php -r 'new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));' 2>/dev/null; do
        echo "Menunggu database..."
        sleep 2
    done

    php artisan migrate --force
    php artisan storage:link 2>/dev/null || true
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    chown -R www-data:www-data storage bootstrap/cache
fi

if [ "$1" = "php" ]; then
    php artisan package:discover --ansi >/dev/null 2>&1 || true
    php artisan config:cache >/dev/null 2>&1 || true
fi

exec "$@"
