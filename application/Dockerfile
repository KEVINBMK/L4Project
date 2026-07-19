FROM php:8.4-fpm-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        libicu-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" dom intl mbstring opcache pdo_mysql xml xmlwriter zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock symfony.lock ./
RUN composer install \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

COPY . .

RUN composer run-script post-install-cmd \
    && mkdir -p var/cache var/log var/sessions \
    && chown -R www-data:www-data var \
    && chmod +x docker/app/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["docker/app/entrypoint.sh"]
CMD ["php-fpm"]
