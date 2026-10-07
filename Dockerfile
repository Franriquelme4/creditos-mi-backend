FROM serversideup/php:8.2-fpm-nginx

ENV SSL_MODE=off
ENV PHP_OPCACHE_ENABLE=1
ENV NGINX_WEBROOT=/var/www/html/public

USER root

RUN install-php-extensions intl gd

COPY --chown=www-data:www-data . /var/www/html

# --prefer-install=auto: si api.github.com falla (504/rate limit), clona desde source
RUN for i in 1 2 3; do \
      composer install --no-dev --optimize-autoloader --no-interaction --prefer-install=auto && break; \
      echo "composer install falló (intento \$i/3), reintentando..."; \
      [ "\$i" = 3 ] && exit 1; \
      sleep 15; \
    done \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

COPY --chmod=755 docker/entrypoint.d/50-laravel.sh /etc/entrypoint.d/50-laravel.sh

USER www-data

EXPOSE 8080
