#--------------------
# Base Stage (no changes)
#--------------------
FROM php:8.2-fpm as base
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    libzip-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl zip

# Install the Redis extension via PECL and enable it
RUN pecl install redis && docker-php-ext-enable redis

# Configure PHP for file uploads
RUN echo "upload_max_filesize = 50M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "post_max_size = 50M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "max_input_time = 300" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/uploads.ini

#--------------------
# Builder Stage
#--------------------
FROM base as builder
WORKDIR /var/www

# Install ALL build-time dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js and npm
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Copy composer and package files first to leverage caching
COPY composer.json composer.lock ./
COPY package.json package-lock.json ./

# Install backend dependencies
RUN composer install --no-scripts --no-autoloader --no-dev --no-interaction --no-progress

# Install frontend dependencies
RUN npm install

# Copy the rest of the application source code
COPY . .

# --- NEW LINE START HERE ---
# MODIFICATION: Create Laravel's cache and storage directories before running artisan
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache
# --- NEW LINE END HERE ---

# Now that all files and directories are here, run the build commands
RUN composer dump-autoload --optimize --no-dev
RUN npm run build

#--------------------
# Final Production Stage
#--------------------
FROM base as production
WORKDIR /var/www

# Copy vendor directory and built application from the builder stage
COPY --from=builder /var/www/vendor /var/www/vendor
COPY --from=builder /var/www /var/www

# Create storage directory structure and set permissions
RUN mkdir -p storage/app/public storage/app/private storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 /var/www/storage /var/www/bootstrap/cache

# Create storage link
RUN php artisan storage:link

# publish livewire assets
RUN php artisan vendor:publish --force --tag=livewire:assets

EXPOSE 9000
CMD ["php-fpm"]
