FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    git unzip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

COPY composer.json .
RUN composer install

COPY public/ /var/www/html/

RUN a2enmod rewrite