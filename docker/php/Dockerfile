FROM php:8.3-fpm-alpine

RUN apk add --no-cache bash git unzip \
    && docker-php-ext-install pdo pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html
