FROM php:8.4-cli

WORKDIR /app

# Install ekstensi PHP dasar yang dibutuhkan Laravel & MySQL
RUN docker-php-ext-install pdo pdo_mysql

COPY . /app

RUN php artisan storage:link --force || true

EXPOSE 8080

CMD ["sh", "-c", "php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php -S 0.0.0.0:${PORT:-8080} -t public"]