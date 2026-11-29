#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "[railway-entrypoint] ERROR: APP_KEY environment variable is missing." >&2
    exit 1
fi

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/public \
    storage/app/private \
    bootstrap/cache

rm -f public/hot

if [ ! -e public/storage ]; then
    echo "[railway-entrypoint] Creating storage symbolic link..."
    php artisan storage:link --force --no-interaction
fi

echo "[railway-entrypoint] Waiting for MySQL database connection..."
MAX_TRIES=30
TRIES=0
until php -r '
    $dbUrl = getenv("DB_URL");
    if ($dbUrl !== false && $dbUrl !== "") {
        $parts = parse_url($dbUrl);
        if ($parts === false || empty($parts["host"])) {
            fwrite(STDERR, "[railway-entrypoint] Invalid DB_URL.\n");
            exit(1);
        }
        $host = $parts["host"];
        $port = (string) ($parts["port"] ?? 3306);
        $database = ltrim((string) ($parts["path"] ?? ""), "/");
        $user = isset($parts["user"]) ? rawurldecode($parts["user"]) : "root";
        $pass = isset($parts["pass"]) ? rawurldecode($parts["pass"]) : "";
    } else {
        $host = getenv("DB_HOST") ?: "127.0.0.1";
        $port = getenv("DB_PORT") ?: "3306";
        $database = getenv("DB_DATABASE") ?: "railway";
        $user = getenv("DB_USERNAME") ?: "root";
        $pass = getenv("DB_PASSWORD") !== false ? getenv("DB_PASSWORD") : "";
    }

    try {
        new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_TIMEOUT => 3,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]
        );
    } catch (Throwable $e) {
        fwrite(STDERR, "[railway-entrypoint] MySQL wait error: {$e->getMessage()}\n");
        exit(1);
    }
    exit(0);
'; do
    TRIES=$((TRIES + 1))
    if [ "$TRIES" -ge "$MAX_TRIES" ]; then
        echo "[railway-entrypoint] MySQL is unavailable after ${MAX_TRIES} attempts. Exiting." >&2
        exit 1
    fi
    echo "[railway-entrypoint] MySQL not ready yet (${TRIES}/${MAX_TRIES}), retrying in 2s..."
    sleep 2
done
echo "[railway-entrypoint] MySQL connection established."

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "[railway-entrypoint] Running database migrations..."
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEED:-false}" = "true" ]; then
    echo "[railway-entrypoint] Seeding database..."
    php artisan db:seed --force --no-interaction
fi

echo "[railway-entrypoint] Caching configuration, events, routes, and views..."
php artisan optimize --no-interaction

chown -R www-data:www-data storage bootstrap/cache

export PORT="${PORT:-8080}"
if [ -f /proc/net/if_inet6 ]; then
    export IPV6_LISTEN="listen [::]:${PORT};"
else
    export IPV6_LISTEN=""
fi

envsubst '${PORT} ${IPV6_LISTEN}' < /etc/nginx/templates/default.conf.template > /etc/nginx/conf.d/default.conf
nginx -t

echo "[railway-entrypoint] Starting PHP-FPM and Nginx on port ${PORT}..."
php-fpm -F &
PHP_FPM_PID=$!

nginx -g 'daemon off;' &
NGINX_PID=$!

cleanup() {
    echo "[railway-entrypoint] Shutting down services..."
    kill -TERM "$PHP_FPM_PID" "$NGINX_PID" 2>/dev/null || true
    wait "$PHP_FPM_PID" 2>/dev/null || true
    wait "$NGINX_PID" 2>/dev/null || true
}

trap cleanup SIGTERM SIGINT

set +e
wait -n "$PHP_FPM_PID" "$NGINX_PID"
EXIT_CODE=$?
set -e

cleanup
exit "$EXIT_CODE"
