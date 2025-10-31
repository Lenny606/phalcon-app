# PHP-FPM 8.3 with Phalcon 6 and common extensions
FROM php:8.3-fpm-alpine

# Install system deps
RUN apk add --no-cache \
    git curl zip unzip bash icu-dev libzip-dev \
    oniguruma-dev libpng-dev libjpeg-turbo-dev libwebp-dev libxml2-dev \
    libpq-dev freetype-dev openssl-dev autoconf g++ make \
    $PHPIZE_DEPS

# PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
 && docker-php-ext-install -j$(nproc) pdo pdo_mysql pdo_pgsql intl zip gd opcache bcmath

# Install Phalcon via PECL and Redis extension
RUN pecl channel-update pecl.php.net \
 && printf "" | pecl install psr \
 && printf "" | pecl install redis \
 && printf "" | pecl install phalcon-6.0.4 \
 && docker-php-ext-enable psr redis phalcon

# Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_HOME=/tmp/composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP config
COPY docker/php/php.ini /usr/local/etc/php/conf.d/php-custom.ini

# Workdir
WORKDIR /var/www

# Create app user (optional)
RUN addgroup -S app && adduser -S -G app app \
 && chown -R app:app /var/www

USER app

CMD ["php-fpm"]
