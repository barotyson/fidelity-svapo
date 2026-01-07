# Usa immagine ufficiale PHP con Apache
FROM php:8.3-apache

# Installa dipendenze di sistema
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Installa estensioni PHP necessarie per Laravel
RUN docker-php-ext-install pdo_mbstring mbstring exif pcntl bcmath gd

# Installa Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Abilita mod_rewrite per Laravel
RUN a2enmod rewrite

# Imposta directory di lavoro
WORKDIR /var/www/html

# Copia il codice del progetto
COPY . .

# Installa dipendenze Composer
RUN composer install --optimize-autoloader --no-dev

# Permessi per storage e cache
RUN chown -R www-data:www-data storage bootstrap/cache

# Configura Apache per puntare alla cartella public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Esposizione porta (Render la gestisce automaticamente)
EXPOSE 80

# Comando di avvio (Apache è già in foreground nell'immagine base)
CMD ["apache2-foreground"]