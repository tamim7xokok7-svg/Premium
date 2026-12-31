FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl4-openssl-dev libonig-dev unzip \
    && docker-php-ext-install pdo_mysql mysqli curl mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html/
COPY railway-start.sh /usr/local/bin/railway-start
RUN chmod +x /usr/local/bin/railway-start \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/storage

EXPOSE 8080
CMD ["/usr/local/bin/railway-start"]
