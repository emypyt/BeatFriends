FROM php:8.2-cli

WORKDIR /ws
COPY ./src/socket /ws

RUN apt-get update && apt-get install -y git unzip

RUN docker-php-ext-install sockets pcntl

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
RUN php composer-setup.php --install-dir=/usr/local/bin --filename=composer

CMD ["sh", "-c", "composer install && php server.php"]