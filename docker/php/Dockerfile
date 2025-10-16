FROM php:8.2-fpm

# 1️⃣ Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2️⃣ Copiar Composer desde imagen oficial (más limpio que descargarlo)
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# 3️⃣ Configurar usuario y permisos para Laravel
RUN useradd -G www-data,root -u 1000 -d /home/laravel laravel \
    && mkdir -p /home/laravel \
    && chown -R laravel:www-data /home/laravel

RUN mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R laravel:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 4️⃣ Configurar directorio de trabajo
WORKDIR /var/www/html

# 5️⃣ Cambiar al usuario no root
USER laravel

# 6️⃣ Comando por defecto
CMD ["php-fpm"]
