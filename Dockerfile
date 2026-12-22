# 1. استخدام صورة PHP الرسمية مع خادم Apache
FROM php:8.2-apache

# 2. تثبيت الحزم والمكتبات الضرورية لمشروع لارافيل وقواعد البيانات
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    default-mysql-client \
    && docker-php-ext-install pdo_mysql pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip

# 3. تثبيت Composer داخل الحاوية
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. تفعيل ميزة mod_rewrite في Apache الخاصة بمسارات لارافيل
RUN a2enmod rewrite

# 5. ضبط مسار المشروع ومجلد public الخاص بلارافيل
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 6. نسخ ملفات المشروع لداخل السيرفر
WORKDIR /var/www/html
COPY . .

# 7. تثبيت اعتماديات Composer للإنتاج
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 8. ضبط صلاحيات مجلدات التخزين والكاش
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 9. جعل السيرفر يستمع للمنفذ المطلوب من منصة Render تلقائياً
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# 10. إعطاء صلاحية التشغيل لسكربت البداية
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]