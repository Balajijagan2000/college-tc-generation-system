FROM php:7.4-apache

# Install system dependencies required for the zip extension
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    && docker-php-ext-install zip

# Install MySQL extensions for your database code
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo_mysql

RUN a2enmod rewrite