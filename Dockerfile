FROM php:8.3.6-apache

# Habilitar módulos de apache detectados en tu entorno (rewrite es vital para Laravel)
RUN a2enmod rewrite headers ssl deflate proxy proxy_fcgi setenvif socache_shmcb

# -------------------------------------------------------------------
# NUEVO PARA LARAVEL: Cambiar el Document Root a la carpeta
# -------------------------------------------------------------------
ENV APACHE_DOCUMENT_ROOT /var/www/html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!<Directory /var/www/>!<Directory ${APACHE_DOCUMENT_ROOT}/>!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/^Listen 80$/Listen 8085/g' /etc/apache2/ports.conf \
    && sed -ri -e 's/<VirtualHost \*:80>/<VirtualHost *:8085>/g' /etc/apache2/sites-available/*.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Instalar dependencias del sistema operativo necesarias para las extensiones PHP
RUN apt-get update && apt-get install -y \
    libbz2-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libicu-dev \
    libmcrypt-dev \
    libxslt1-dev \
    libzip-dev \
    libffi-dev \
    libonig-dev \
    unzip \
    git \
    curl \
    xz-utils \
    && rm -rf /var/lib/apt/lists/*

# Configurar e instalar extensiones principales de PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    bz2 \
    calendar \
    exif \
    ffi \
    gd \
    gettext \
    intl \
    mysqli \
    pdo_mysql \
    pcntl \
    shmop \
    sockets \
    sysvmsg \
    sysvsem \
    sysvshm \
    xsl \
    opcache \
    zip

# Mcrypt ya no es nativo en PHP 8+, se instala vía PECL
RUN pecl install mcrypt && docker-php-ext-enable mcrypt

# -------------------------------------------------------------------
# NUEVO PARA LARAVEL: Instalar Composer globalmente
# -------------------------------------------------------------------
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# -------------------------------------------------------------------
# NUEVO: Instalar Node.js v18.19.1 y NPM
# -------------------------------------------------------------------
RUN curl -fsSLO https://nodejs.org/dist/v18.19.1/node-v18.19.1-linux-x64.tar.xz \
    && tar -xJf node-v18.19.1-linux-x64.tar.xz -C /usr/local --strip-components=1 \
    && rm node-v18.19.1-linux-x64.tar.xz

# Copiar tu archivo de configuración de PHP con los límites modificados
COPY ./custom-php.ini /usr/local/etc/php/conf.d/custom-php.ini

COPY . /var/www/html
# Establecer el directorio de trabajo
WORKDIR /var/www/html