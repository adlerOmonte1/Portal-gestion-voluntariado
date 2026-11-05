FROM php:8.4-fpm

ARG UID=1000
ARG GID=1000

# Extensiones de PHP que necesita Laravel con MySQL
RUN apt-get update && apt-get install -y \
        git \
        unzip \
        libzip-dev \
        libicu-dev \
    && docker-php-ext-install pdo_mysql zip intl bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_HOME=/tmp/composer

# Evita el aviso de Git por el dueño de la carpeta montada
RUN git config --system --add safe.directory /var/www

# El usuario del contenedor usa el mismo UID/GID que el del equipo
RUN groupmod -o -g ${GID} www-data && usermod -o -u ${UID} -g www-data www-data

WORKDIR /var/www

USER www-data
