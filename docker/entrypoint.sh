#!/bin/bash
set -e

echo "Waiting for database..."
for i in $(seq 1 30); do
    if php -r "
        try {
            new PDO(
                'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
                getenv('DB_USERNAME'),
                getenv('DB_PASSWORD')
            );
            exit(0);
        } catch (Throwable \$e) {
            exit(1);
        }
    " 2>/dev/null; then
        break
    fi
    sleep 2
done

rm -f bootstrap/cache/packages.php bootstrap/cache/services.php
php artisan package:discover --ansi

# Pastikan view/config tidak stale saat development dengan bind mount
php artisan view:clear --ansi 2>/dev/null || true
php artisan config:clear --ansi 2>/dev/null || true

if [ ! -f vendor/autoload.php ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

echo "Running migrations..."
php artisan migrate --force

if [ ! -L public/storage ]; then
    echo "Creating storage link..."
    php artisan storage:link
fi

exec apache2-foreground
