#!/bin/bash

# المنفذ الافتراضي
PORT=${PORT:-80}
export PORT

# مسح الكاش لضمان تحديث الإعدادات
php artisan config:clear
php artisan route:clear
php artisan view:clear

# تشغيل خادم Apache
exec apache2-foreground