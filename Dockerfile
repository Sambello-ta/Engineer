FROM php:8.4-apache-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY deploy/engineer.conf /etc/apache2/conf-enabled/engineer.conf
COPY deploy/iniciar-bd.php deploy/postgresql.sql /opt/engineer/
COPY *.html *.php /var/www/html/

EXPOSE 80
CMD ["sh", "-c", "php /opt/engineer/iniciar-bd.php && exec apache2-foreground"]
