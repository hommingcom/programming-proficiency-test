FROM php:8.4-alpine

# Timezone
RUN echo "UTC" > /etc/timezone

# System dependencies
RUN apk add --no-cache \
    libressl \
    autoconf \
    gcc \
    g++ \
    libtool \
    make \
    git \
    zip \
    unzip \
    curl \
    nodejs \
    npm \
    bash

# Composer
RUN curl -sS https://getcomposer.org/installer -o composer-setup.php \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && rm composer-setup.php

# PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Working directory
WORKDIR /programming-proficiency-test

# Copy project files BEFORE installing dependencies
COPY . /programming-proficiency-test

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist

# Install JS dependencies
RUN npm install

# Expose port for Vue dev server
EXPOSE 8080

# Default command: keeps container alive for interactive work
CMD ["tail", "-f", "/dev/null"]
