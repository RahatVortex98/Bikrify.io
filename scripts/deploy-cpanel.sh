#!/usr/bin/env bash

set -Eeuo pipefail

APP_PATH="/home/techstringit/bikrify.xyz"
REPOSITORY_PATH="/home/techstringit/repositories/Bikrify.io"
DEPLOY_ROOT="/home/techstringit/bikrify-deploy"
PHP_BIN="/opt/alt/php84/usr/bin/php"
COMPOSER_BIN="$DEPLOY_ROOT/composer.phar"
LOCK_FILE="$DEPLOY_ROOT/cpanel-deploy.lock"
WORK_PATH=""

cleanup() {
    if [[ -n "$WORK_PATH" && -d "$WORK_PATH" ]]; then
        rm -rf -- "$WORK_PATH"
    fi
}

bring_site_up() {
    if [[ -f "$APP_PATH/artisan" && -x "$PHP_BIN" ]]; then
        "$PHP_BIN" "$APP_PATH/artisan" up >/dev/null 2>&1 || true
    fi
}

on_exit() {
    bring_site_up
    cleanup
}

trap on_exit EXIT

mkdir -p "$DEPLOY_ROOT"
exec 9>"$LOCK_FILE"
/bin/flock -n 9 || {
    echo "Another cPanel deployment is already running."
    exit 1
}

if [[ ! -x "$PHP_BIN" ]]; then
    echo "The configured PHP binary is unavailable: $PHP_BIN"
    exit 1
fi

if [[ ! -f "$COMPOSER_BIN" ]]; then
    echo "Composer is unavailable: $COMPOSER_BIN"
    exit 1
fi

if [[ -f "$APP_PATH/vendor/autoload.php" ]]; then
    "$PHP_BIN" "$APP_PATH/artisan" down --render="errors::503" || true
fi

WORK_PATH="$(mktemp -d "$DEPLOY_ROOT/cpanel-release.XXXXXX")"
git -C "$REPOSITORY_PATH" archive --format=tar HEAD | tar -xf - -C "$WORK_PATH"

cd "$WORK_PATH"
"$PHP_BIN" "$COMPOSER_BIN" install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader --no-scripts
npm ci
npm run build

tar \
    --exclude='.git' \
    --exclude='.git*' \
    --exclude='.env*' \
    --exclude='node_modules' \
    --exclude='storage' \
    --exclude='public/storage' \
    --exclude='public/hot' \
    --exclude='bootstrap/cache/*.php' \
    --exclude='database/*.sqlite' \
    -cf - . | tar -xf - -C "$APP_PATH"

cd "$APP_PATH"
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
rm -f bootstrap/cache/*.php

"$PHP_BIN" artisan package:discover
"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize
"$PHP_BIN" artisan queue:restart || true

echo "cPanel deployment completed successfully."
