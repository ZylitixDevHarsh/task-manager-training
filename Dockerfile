FROM php:7.1-fpm

RUN sed -i \
  -e 's|deb.debian.org|archive.debian.org|g' \
  -e 's|security.debian.org|archive.debian.org|g' \
  /etc/apt/sources.list

RUN echo "Acquire::Check-Valid-Until false;" > /etc/apt/apt.conf.d/99no-check-valid

RUN apt-get update || true

RUN apt-get install -y \
  curl git nano zlib1g-dev libzip-dev

RUN docker-php-ext-install zip pdo pdo_mysql mysqli

