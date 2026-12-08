# Entorno de desarrollo con la versión de PHP actual del proyecto.
# Durante la migración se cambia el número de versión (7.4 -> 8.1 -> 8.3).
FROM php:7.4-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libfreetype6-dev libjpeg-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql zip gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
