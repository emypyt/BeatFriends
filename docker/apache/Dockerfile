# Image officielle PHP + Apache
FROM php:8.2-apache

# Activer mod_rewrite pour ton routing MVC
RUN a2enmod rewrite

# Installer extensions PHP nécessaires pour MySQL
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Autoriser Apache à lire les .htaccess
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

RUN echo "ServerName localhost" | tee -a /etc/apache2/apache2.conf

# Définir le répertoire de travail
WORKDIR /var/www/html
