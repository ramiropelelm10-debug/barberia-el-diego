FROM php:8.2-cli

# Instalamos las dependencias del sistema y la extensión de PostgreSQL para PHP
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    zip \
    curl \
    && docker-php-ext-install pdo pdo_pgsql

# Descargamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

# Al arrancar, instalamos dependencias y levantamos el servidor de Laravel
CMD bash -c "composer install && php artisan serve --host=0.0.0.0 --port=8000"