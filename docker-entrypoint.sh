#!/bin/bash

PORT=${PORT:-80}
export PORT

php artisan config:clear
php artisan route:clear
php artisan view:clear

# إنشاء الجداول وزرع حساب الأدمن الرسمي
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground