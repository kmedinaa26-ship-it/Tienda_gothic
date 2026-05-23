FROM php:8.2-apache

# Instalar extensiones para MySQL
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Habilitar mod_rewrite (para URLs limpias)
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html/

# Permisos importantes
RUN chown -R www-data:www-data /var/www/html