#!/bin/bash

PORT=${PORT:-80}
export PORT

# كاش وتنظيف الإعدادات
php artisan config:clear
php artisan route:clear
php artisan view:clear

# إنشاء وتحديث الجداول في PostgreSQL تلقائياً
php artisan migrate --force

# تشغيل السيرفر
exec apache2-foreground