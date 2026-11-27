FROM php:8.3-fpm

# Instala dependências do sistema operacional e extensões PHP necessárias para o Laravel 11 e MySQL
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Copia o Composer oficial para dentro da imagem do PHP 8.3
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho padrão dentro do container
WORKDIR /var/www/html
