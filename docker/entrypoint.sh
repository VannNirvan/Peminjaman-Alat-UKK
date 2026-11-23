#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Bind Apache dynamically to Render's $PORT
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Optional: write Aiven CA certificate from environment variable if provided
if [ -n "${DB_SSL_CA_PEM:-}" ]; then
    printf "%b\n" "${DB_SSL_CA_PEM}" > /tmp/aiven-ca.pem
    export MYSQL_ATTR_SSL_CA="/tmp/aiven-ca.pem"
elif [ -z "${MYSQL_ATTR_SSL_CA:-}" ] && [ -f "/etc/ssl/certs/ca-certificates.crt" ]; then
    export MYSQL_ATTR_SSL_CA="/etc/ssl/certs/ca-certificates.crt"
fi

# Ensure writable Laravel runtime directories
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Ensure public storage symlink exists
php artisan storage:link --force >/dev/null 2>&1 || true

# Clear stale caches and rebuild production caches
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Run migrations and one-time initial seeding if enabled
if [ "${AUTO_MIGRATE:-true}" = "true" ]; then
    echo "[entrypoint] Menjalankan migrasi database..."
    php artisan migrate --force
fi

if [ "${AUTO_SEED_IF_EMPTY:-true}" = "true" ]; then
    USER_COUNT=$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        try {
            echo Illuminate\Support\Facades\DB::table("users")->count();
        } catch (Throwable $e) {
            echo "-1";
        }
    ' 2>/dev/null || echo "-1")

    if [ "${USER_COUNT}" = "0" ]; then
        echo "[entrypoint] Tabel users masih kosong, menjalankan DatabaseSeeder awal..."
        php artisan db:seed --force
    else
        echo "[entrypoint] Database sudah berisi data (users=${USER_COUNT}), lewati seeding."
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[entrypoint] Menjalankan Apache pada port ${PORT}..."
exec apache2-foreground
