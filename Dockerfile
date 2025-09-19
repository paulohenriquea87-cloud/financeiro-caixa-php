# Imagem PHP com extensões necessárias
FROM php:8.2-fpm

# Instalar dependências do sistema
RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Criar diretório de app
WORKDIR /var/www/html

# Copiar arquivos do projeto
COPY . .

# Instalar dependências PHP
RUN composer install --no-interaction --prefer-dist

# Permissões do banco
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data

CMD ["php-fpm"]
