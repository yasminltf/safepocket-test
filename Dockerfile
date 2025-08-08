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
COPY php.ini /usr/local/etc/php/conf.d/uploads.ini


#--------------------
# Builder Stage (Corrected Order)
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

# Install backend dependencies (without scripts, for now)
RUN composer install --no-scripts --no-autoloader --no-dev --no-interaction

# Copy frontend dependency files
COPY package.json package-lock.json ./
# Install frontend dependencies
RUN npm install

# --- CORRECTION ---
# Copy the rest of the application source code HERE.
# This ensures artisan and other build tools have the full context.
COPY . .

# Now that all files are in place, run the build commands.
# `composer dump-autoload` will now succeed as it can find bootstrap/cache.
RUN composer dump-autoload --optimize --no-dev
RUN npm run build

# Clean up build artifacts that are not needed in production
RUN rm -rf node_modules


#--------------------
# Final Production Stage (This is where the major speed-up happens)
#--------------------
FROM base as production
WORKDIR /var/www

# IMPORTANT: Set permissions on the parent directory before copying files into it.
# Then, copy files with the correct ownership from the start.
RUN chown www-data:www-data /var/www

# Copy only the necessary production files from the builder stage.
# The --chown flag is much faster than running `chown -R` later.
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

# No longer need the slow `chown -R` command here.

# Set specific, necessary permissions. This is faster and more secure.
# This command runs on far fewer files than the original chown.
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Publish livewire assets
RUN php artisan vendor:publish --force --tag=livewire:assets

EXPOSE 9000
CMD ["php-fpm"]
