FROM php:8.4-cli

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

# Prepare .env and SQLite database
RUN cp .env.example .env
RUN touch database/database.sqlite

# Install Composer packages
RUN composer install --no-dev --optimize-autoloader

# Generate Application Key & Set Permissions
RUN php artisan key:generate --force
RUN chmod -R 777 storage bootstrap/cache database

# Expose port
EXPOSE 8080

# Environment variables
ENV PORT=8080
ENV APP_ENV=production
ENV APP_DEBUG=true
ENV LOG_CHANNEL=stderr

# Entrypoint command to run migrations and start server
CMD php artisan migrate:fresh --force && php artisan serve --host=0.0.0.0 --port=8080
