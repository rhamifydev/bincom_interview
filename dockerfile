FROM php:8.4-fpm-alpine

# Install system dependencies and PHP extensions (including pgsql for Aiven)
RUN apk add --no-cache nginx supervisor postgresql-dev icu-dev oniguruma-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql mbstring bcmath intl zip opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application files
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Configure Nginx (you need a simple nginx config file)
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf

# Render provides $PORT; Nginx listens on it
ENV PORT=8080
EXPOSE 8080

# On boot: cache config/routes/views, migrate, then serve
CMD sh -c "php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan migrate:fresh --seed --force && supervisord -c /etc/supervisord.conf"
