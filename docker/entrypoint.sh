#!/bin/bash
set -e

# Function to wait for database
wait_for_db() {
    echo "Waiting for database to be ready..."
    while ! php artisan tinker --execute="DB::connection()->getPdo();" > /dev/null 2>&1; do
        echo "Database not ready, waiting 5 seconds..."
        sleep 5
    done
    echo "Database is ready!"
}

# Function to wait for Redis
wait_for_redis() {
    echo "Waiting for Redis to be ready..."
    while ! php artisan tinker --execute="Redis::ping();" > /dev/null 2>&1; do
        echo "Redis not ready, waiting 5 seconds..."
        sleep 5
    done
    echo "Redis is ready!"
}

# Copy public files to volume if running as app container
if [ "${CONTAINER_ROLE:-app}" = "app" ]; then
    echo "Setting up public files..."
    # Always copy public files to ensure built assets are available
    if [ -d "/tmp/public" ]; then
        echo "Copying built assets to public volume..."
        cp -R /tmp/public/* /var/www/html/public/ 2>/dev/null || true
        # Ensure proper permissions
        chown -R www:www /var/www/html/public
    fi
fi

# Wait for dependencies
wait_for_db
wait_for_redis

# Run migrations if this is the app container
if [ "${CONTAINER_ROLE:-app}" = "app" ]; then
    echo "Running database migrations..."
    php artisan migrate --force --no-interaction
    
    echo "Creating storage link..."
    php artisan storage:link --force
    
    echo "Clearing caches..."
    php artisan cache:clear
    php artisan view:clear
    php artisan config:clear
    
    echo "Caching configuration..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# Execute the main command
exec "$@" 