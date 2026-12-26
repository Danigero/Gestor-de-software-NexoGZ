FROM php:8.4-fpm-alpine

# Instalar dependencias del sistema y extensiones de PHP necesarias para Symfony y MySQL
RUN apk add --no-cache \
    icu-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    nginx \
    supervisor \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql intl zip opcache

# Copiar Composer desde la imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar directorio de trabajo
WORKDIR /var/www/html

# Copiar el código fuente
COPY . .

# Configurar Nginx y Supervisor para servir HTTP y PHP-FPM
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf

# Instalar dependencias con Composer
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader

# Publicar los recursos compilados de AssetMapper
RUN APP_ENV=prod APP_SECRET=build-time-secret php bin/console asset-map:compile

# Ajustar permisos para carpetas de caché y logs
RUN chown -R www-data:www-data /var/www/html/var /var/www/html/public

EXPOSE 80

CMD ["sh", "-c", "php bin/console doctrine:migrations:migrate --no-interaction && exec supervisord -c /etc/supervisord.conf"]