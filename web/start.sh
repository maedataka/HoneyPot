#!/bin/bash

PHP_FPM_VERSION=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')

sed -i 's|^listen = .*|listen = 127.0.0.1:9000|' /etc/php/${PHP_FPM_VERSION}/fpm/pool.d/www.conf

chown www-data:www-data /var/www/html/upload/uploads
chmod 777 /var/www/html/upload/uploads

mkdir -p /run/php
php-fpm${PHP_FPM_VERSION} --daemonize

exec /usr/local/apache2/bin/httpd -DFOREGROUND
