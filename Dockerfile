FROM php:8.2-apache

# Instalar dependencias PHP, Composer y Node.js
RUN apt-get update && apt-get install -y \
    git nano curl unzip \
    libbz2-dev libcurl4-openssl-dev libgmp-dev libicu-dev libldap2-dev \
    libxml2-dev libonig-dev libxslt1-dev libzip-dev libpng-dev \
    libjpeg62-turbo-dev libfreetype6-dev \
    libpq-dev \
    nodejs npm \
    && curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer \
    && docker-php-ext-install pdo_mysql

# Activar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar configuración de virtual host
COPY vhosts.conf /etc/apache2/sites-available/000-default.conf

# Establecer directorio de trabajo
WORKDIR /var/www/html
COPY . /var/www/html

# Permisos para Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Permisos específicos para Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
