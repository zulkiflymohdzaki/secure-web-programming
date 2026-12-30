FROM php:8.6-cli
RUN docker-php-ext-install mysqli pdo_mysql
WORKDIR /code
CMD ["php", "-S", "0.0.0.0:80", "-t", "/code"]
