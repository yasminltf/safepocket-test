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
        # Ensure the public directory exists and copy all files
        mkdir -p /var/www/html/public
        cp -R /tmp/public/* /var/www/html/public/ 2>/dev/null || true
        # Copy hidden files as well
        cp -R /tmp/public/.* /var/www/html/public/ 2>/dev/null || true
        # Ensure proper permissions
        chown -R www:www /var/www/html/public
        chmod -R 755 /var/www/html/public
        echo "Public assets copied successfully"
        ls -la /var/www/html/public/build 2>/dev/null || echo "No build directory found"
    else
        echo "Warning: No /tmp/public directory found"
    fi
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