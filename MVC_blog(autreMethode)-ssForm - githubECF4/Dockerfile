# Image
FROM php:8.2-apache

#  MySQL install
RUN docker-php-ext-install pdo pdo_mysql

# public = root of the project
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Replace the previous Apache root in the config files
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copie of project in a container
COPY . /var/www/html/

EXPOSE 80