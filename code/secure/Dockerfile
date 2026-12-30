FROM php:8.6-apache
RUN docker-php-ext-configure mbstring --disable-mbregex \
 && docker-php-ext-install mysqli mbstring
RUN sed -ri 's!/var/www/html!/var/www/app/public!g' \
      /etc/apache2/sites-available/000-default.conf
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
RUN install -d -o www-data /var/www/app/storage/uploads /var/www/app/storage/logs
