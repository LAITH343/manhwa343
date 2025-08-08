FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    nginx \
    curl \
    libzip-dev \
    libicu-dev \
    libsqlite3-dev \
    unzip \
    zip \
    git 

RUN docker-php-ext-install pdo pdo_sqlite zip intl

COPY default.conf /etc/nginx/sites-enabled/default

WORKDIR /var/www/html/

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80

VOLUME [ "/var/www/html/storage/app/private" ]

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD curl --fail http://localhost/up || exit 1

CMD service nginx start && php-fpm
