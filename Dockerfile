#--------------------
# Base Stage (no changes)
#--------------------
FROM php:8.2-fpm as base
WORKDIR /var/www

# Install system dependencies in a single layer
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

# Configure PHP for file uploads by copying a single config file
COPY --chown=www-data:www-data php.ini /usr/local/etc/php/conf.d/uploads.ini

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
# Install backend dependencies
RUN composer install --no-interaction --no-plugins --no-scripts --no-autoloader --no-dev

# Copy package files and install frontend dependencies
COPY package.json package-lock.json ./
RUN npm install

# Copy the rest of the application source code
# This will be faster if you have a .dockerignore file
COPY . .

# Generate autoloader
RUN composer dump-autoload --optimize --no-dev

# Build frontend assets
RUN npm run build

# Clean up build artifacts that are not needed in production
RUN rm -rf node_modules

#--------------------
# Final Production Stage
#--------------------
FROM base as production
WORKDIR /var/www

## --- MODIFICATION 1: Selectively copy files and set ownership simultaneously ---
# Instead of copying all of /var/www, copy only what's needed for production.
# The --chown flag sets ownership during the copy, which is much faster than a separate RUN chown -R.
COPY --from=builder --chown=www-data:www-data /var/www/app /var/www/app
COPY --from=builder --chown=www-data:www-data /var/www/bootstrap /var/www/bootstrap
COPY --from=builder --chown=www-data:www-data /var/www/config /var/www/config
COPY --from=builder --chown=www-data:www-data /var/www/database /var/www/database
COPY --from=builder --chown=www-data:www-data /var/www/public /var/www/public
COPY --from=builder --chown=www-data:www-data /var/www/resources /var/www/resources
COPY --from=builder --chown=www-data:www-data /var/www/routes /var/www/routes
COPY --from=builder --chown=www-data:www-data /var/www/storage /var/www/storage
COPY --from=builder --chown=www-data:www-data /var/www/vendor /var/www/vendor
COPY --from=builder --chown=www-data:www-data /var/www/artisan /var/www/artisan
COPY --from=builder --chown=www-data:www-data /var/www/composer.json /var/www/composer.json

## --- MODIFICATION 2: Remove the slow chown command ---
# The chown command is no longer needed because of the --chown flag in the COPY instructions above.
# RUN chown -R www-data:www-data /var/www

## --- MODIFICATION 3: Set permissions on fewer, specific directories ---
# This is faster and more secure than changing the entire /var/www directory.
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Create storage link
RUN php artisan storage:link

# Publish livewire assets
RUN php artisan vendor:publish --force --tag=livewire:assets

EXPOSE 9000
CMD ["php-fpm"]
