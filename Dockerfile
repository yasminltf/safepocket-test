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

# Configure PHP (assuming a php.ini file exists in your project)
COPY php.ini /usr/local/etc/php/conf.d/uploads.ini


#--------------------
# Builder Stage (Corrected with Caching Commands)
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

# Copy dependency definition files
COPY composer.json composer.lock ./
COPY package.json package-lock.json ./

# Explicitly create cache directories and set broad permissions for the build process.
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache

# Install dependencies
RUN composer install --no-scripts --no-autoloader --no-dev --no-interaction --no-progress
RUN npm install

# Copy the rest of the application source code
COPY . .

# Generate the optimized autoloader
RUN composer dump-autoload --optimize --no-dev

# ----------------- THE FIX IS HERE -----------------
# Generate optimized production caches.
# This is CRITICAL for performance and for Ziggy to find all named routes.
# The `route:cache` command must run BEFORE `npm run build`.
RUN php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache && \
    php artisan event:cache

# Now, build the frontend assets. Vite/NPM will now have access
# to the cached routes via the @routes directive.
RUN npm run build

# Clean up build artifacts that are not needed in production
RUN rm -rf node_modules


#--------------------
# Final Production Stage (no changes needed here)
#--------------------
FROM base as production
WORKDIR /var/www

# Change ownership of the target directory first
RUN chown www-data:www-data /var/www

# Copy only the necessary production files from the builder stage.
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

# Set the final, more secure permissions for the runtime environment.
RUN chmod -R 775 /var/w ww/storage /var/www/bootstrap/cache

# Publish livewire assets (if you are using Livewire)
# If not, you can safely remove this line.
RUN php artisan vendor:publish --force --tag=livewire:assets

EXPOSE 9000
CMD ["php-fpm"]
