#!/bin/bash
# veloxa.aestheticlinics.net: run on the aestheticlinics Hostinger box after the code is in ~/veloxa.
# Separate checkout, .env and web folder from crm.aestheticlinics.net.
set -euo pipefail
APP=/home/u744025943/veloxa
WEB=/home/u744025943/domains/aestheticlinics.net/public_html/veloxa
PHP="php -d disable_functions="
COMPOSER=/usr/local/bin/composer

cd "$APP"

mkdir -p bootstrap/cache storage/framework/{cache,sessions,views} storage/logs storage/app/public
chmod -R ug+rwX bootstrap/cache storage

$PHP $COMPOSER install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

cp -a public/. "$WEB/"
cp scripts/hostinger-veloxa-index.php "$WEB/index.php"

$PHP artisan config:clear
$PHP artisan view:clear

echo "Deployed to $WEB"
