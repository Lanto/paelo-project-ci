#!/bin/sh
set -xe
start=$SECONDS

echo "Mise a jour du projet"

echo "git pull"
git pull
echo "git pull OK"

echo "composer install"
composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs
echo "composer install OK"

echo "clear:cache"
php artisan cache:clear
echo "clear:cache OK"

echo "install assets"
npm cache clean
npm install --production
echo "install assets OK"

echo "laravel optim"
php artisan optimize:clear
php artisan optimize
echo "install assets OK"

echo "laravel optim"
sudo supervisorctl status
sudo supervisorctl reread
sudo supervisorctl reload
echo "install assets OK"

duration=$(( SECONDS - start ))

echo "Mise a jour terminee en $duration secondes"
