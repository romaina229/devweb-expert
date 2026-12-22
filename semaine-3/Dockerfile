# syntax=docker/dockerfile:1

FROM php:8.2-apache

LABEL org.opencontainers.image.title="tp-docker-php"

WORKDIR /var/www/html

COPY index.php info.php health.php ./

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
  CMD php -r '$c=@file_get_contents("http://localhost/health.php"); exit($c===false ? 1 : 0);'