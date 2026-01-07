# Immagine base PHP 8.3 con Apache
FROM php:8.3-apache

# Installa dipendenze di sistema necessarie
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configura e installa estensioni PHP (incluso GD con supporto completo)
RUN docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install pdo mbstring exif pcntl bcmath gd

# Installa Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Abilita mod_rewrite (necessario per Laravel)
RUN a2enmod rewrite

# Imposta directory di lavoro
WORKDIR /var/www/html

# Copia il codice
COPY . .

# Installa dipendenze Composer
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Esegui migrazioni, cache e permessi
RUN php artisan migrate --force \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && php artisan storage:link \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Permessi per Laravel
RUN chown -R www-data:www-data storage bootstrap/cache

# Configura Apache per puntare a /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Espone porta (Render la gestisce)
EXPOSE 80

# Avvia Apache
CMD ["apache2-foreground"]