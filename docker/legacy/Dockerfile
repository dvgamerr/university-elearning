FROM php:8.5-apache

RUN docker-php-ext-install pdo_mysql

COPY docker/legacy/php.ini /usr/local/etc/php/conf.d/app.ini
COPY --chown=www-data:www-data _old/ /var/www/html/
