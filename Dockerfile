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
# Builder Stage (Corrected with Permissions Fix)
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

# --- THE FIX IS HERE ---
# Explicitly create cache directories and set broad permissions for the build process.
# This ensures that the 'root' user running Composer/Artisan can write here.
# This mirrors the logic from your original, working Dockerfile.
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache

# Install dependencies
RUN composer install --no-scripts --no-autoloader --no-dev --no-interaction --no-progress
RUN npm install

# Copy the rest of the application source code
COPY . .

# Now that all files and directories are here, run the build commands.
# `composer dump-autoload` will now succeed.
RUN composer dump-autoload --optimize --no-dev

# Set environment for cache operations during build
ENV CACHE_STORE=file
ENV SESSION_DRIVER=file
ENV DB_CONNECTION=
ENV APP_URL=https://safepocket.eu

# Clear all caches before building assets
RUN php artisan cache:clear && \
    php artisan config:clear && \
    php artisan view:clear && \
    php artisan route:clear

# Generate Ziggy routes before building assets
RUN php artisan ziggy:generate

# Only cache routes for build process (not config which contains sensitive data)
RUN php artisan route:cache

# Build frontend assets
RUN npm run build

# Prune to production dependencies only (needed for SSR)
RUN npm prune --production


#--------------------
# Final Production Stage (The key optimization - remains unchanged)
#--------------------
FROM base as production
WORKDIR /var/www

# Install Node.js for SSR support
RUN apt-get update && apt-get install -y --no-install-recommends curl \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Change ownership of the target directory first
RUN chown www-data:www-data /var/www

# Copy only the necessary production files from the builder stage.
# Using --chown is what solves your original 2-minute `chown -R` problem.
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
COPY --from=builder --chown=www-data:www-data /var/www/package.json /var/www/package.json
COPY --from=builder --chown=www-data:www-data /var/www/node_modules /var/www/node_modules

# Set the final, more secure permissions for the runtime environment.
# This overwrites the broad '777' permissions from the builder stage.
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Set environment for production operations
ENV APP_ENV=production

# Note: Config caching should be done at runtime when all environment variables are available
# RUN php artisan config:cache

# Publish livewire assets
RUN php artisan vendor:publish --force --tag=livewire:assets

EXPOSE 9000
CMD ["php-fpm"]
