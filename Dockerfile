FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql && echo 'DirectoryIndex main.php' > /etc/apache2/conf-enabled/todo.conf
COPY app/ /var/www/html/
RUN find /var/www/html -name '*.php' -exec php -l {} \; > /tmp/lint && ! grep 'Errors parsing' /tmp/lint
