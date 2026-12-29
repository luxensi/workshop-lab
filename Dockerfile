FROM php:8.4-apache
RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install -j2 pdo_mysql pdo_pgsql \
 && rm -rf /var/lib/apt/lists/*
COPY www/ /var/www/html/
