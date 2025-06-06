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

# With bind mounts, we don't need to copy public files
# The entire application directory is already mounted
if [ "${CONTAINER_ROLE:-app}" = "app" ]; then
    echo "Using bind mount setup - application files are already available"
    
    # Ensure storage directories exist and are writable
    mkdir -p storage/logs
    mkdir -p storage/framework/{cache,sessions,views}
    mkdir -p storage/app/public
    mkdir -p bootstrap/cache
    
    # Set permissions only for directories we can control
    chmod -R 755 storage bootstrap/cache 2>/dev/null || echo "Note: Could not set permissions (using bind mounts)"
fi

# Wait for dependencies
wait_for_db
wait_for_redis

# Run migrations and optimizations if this is the app container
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
    
    # Only cache events if there are any event listeners
    if php artisan event:list --format=json 2>/dev/null | grep -q '"events"'; then
        echo "Caching events..."
        php artisan event:cache
    fi
fi

# Execute the main command
exec "$@" 