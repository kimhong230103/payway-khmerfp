FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
        git \
        unzip \
        libpq-dev \
        libzip-dev \
        libsqlite3-dev \
        sqlite3 \
    && docker-php-ext-install \
        pdo \
        pdo_sqlite \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN mkdir -p database \
    && touch database/database.sqlite

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    && chmod -R 775 storage bootstrap/cache database

COPY docker-start.sh /usr/local/bin/docker-start.sh

RUN chmod +x /usr/local/bin/docker-start.sh

CMD ["/usr/local/bin/docker-start.sh"]