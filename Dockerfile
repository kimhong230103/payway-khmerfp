FROM php:8.2-cli

# System deps + PHP extensions Laravel/PayWay need (pgsql for Render's free
# Postgres, mysql kept too in case you switch back to Railway's MySQL).
RUN apt-get update && apt-get install -y \
        git unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chmod -R 775 storage bootstrap/cache

COPY docker-start.sh /usr/local/bin/docker-start.sh
RUN chmod +x /usr/local/bin/docker-start.sh

# Render/Railway both inject $PORT at runtime — never hardcode it.
CMD ["/usr/local/bin/docker-start.sh"]
