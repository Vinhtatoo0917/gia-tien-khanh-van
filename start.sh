#!/bin/sh
set -e

APP_KEY=$(php -r '
$k = getenv("APP_KEY") ?: "";
if (str_starts_with($k, "base64:") && strlen((string) base64_decode(substr($k, 7), true)) === 32) {
    echo $k;
} else {
    echo "base64:" . base64_encode(hash("sha256", $k ?: "gia-tien-khanh-van-key", true));
}
')
export APP_KEY

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
