# ==============================================================================
# Estágio 1: Dependências PHP (Composer)
# ==============================================================================
FROM composer:2 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --prefer-dist \
    --ignore-platform-reqs

# ==============================================================================
# Estágio 2: Compilação de Assets Frontend (Vite + Tailwind CSS 4)
# ==============================================================================
FROM node:20-alpine AS frontend

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
# Necessário para o @source do Tailwind CSS 4 que escaneia views de paginação do Laravel
COPY --from=vendor /app/vendor ./vendor

RUN npm run build

# ==============================================================================
# Estágio 3: Imagem Final da Aplicação (PHP 8.3 FPM)
# ==============================================================================
FROM php:8.3-fpm-alpine

# Instalar dependências do sistema e bibliotecas para extensões PHP
RUN apk add --no-cache \
    bash \
    curl \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    sqlite \
    sqlite-dev \
    unzip \
    zip \
    && docker-php-ext-install \
        bcmath \
        exif \
        gd \
        mbstring \
        opcache \
        pcntl \
        pdo_mysql \
        pdo_sqlite \
        zip \
    && rm -rf /var/cache/apk/*

# Copiar binário do Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar código-fonte da aplicação e script de inicialização
COPY . /var/www/html
COPY docker-entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

# Copiar dependências do Composer e assets compilados do Vite
COPY --from=vendor /app/vendor /var/www/html/vendor
COPY --from=frontend /app/public/build /var/www/html/public/build
COPY --from=frontend /app/public/build /var/www/html/public/build-cache

# Executar autoload dump otimizado do Composer
RUN composer dump-autoload --optimize --no-dev

# Ajustar permissões para o usuário www-data
RUN mkdir -p storage/framework/sessions \
             storage/framework/views \
             storage/framework/cache/data \
             storage/logs \
             bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
