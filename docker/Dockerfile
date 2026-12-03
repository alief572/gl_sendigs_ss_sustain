FROM php:8.5.12-apache

# gd dan mbstring dibutuhkan mpdf.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install mysqli pdo_mysql mbstring gd \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html
COPY application/config/docker/ /var/www/html/application/config/development/
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

RUN mkdir -p application/cache/sessions application/cache/mpdf application/logs \
    && chown -R www-data:www-data application/cache application/logs

ENV CI_ENV=development
