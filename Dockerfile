FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libzip-dev zip unzip nginx

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .
COPY nginx/default.conf /etc/nginx/sites-available/default

RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 80

CMD php artisan config:clear && \
    php artisan migrate --force && \
    php artisan tinker --execute="\App\Models\User::firstOrCreate(['email' => 'pabloangel451@gmail.com'], ['name' => 'Pablo Angel', 'password' => bcrypt('123456')]);" && \
    php-fpm -D && \
    nginx -g "daemon off;"

