FROM php:8.2-cli

# Install dependencies
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    zip \
    unzip \
    git \
    curl

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_sqlite

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set Working Directory
WORKDIR /var/www/html

# Copy application files from admin-panel folder
COPY admin-panel/ .

# Install Composer packages
RUN composer install --no-dev --optimize-autoloader

# Setup storage directory permissions
RUN chmod -R 777 storage bootstrap/cache database

# Expose port
EXPOSE 8080

# Entrypoint command to run migrations, seed data, and start server
CMD php artisan migrate:fresh --force --seed && php artisan serve --host=0.0.0.0 --port=8080
