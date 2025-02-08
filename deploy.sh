#!/bin/bash

# Make script executable with: chmod +x deploy.sh

# Pull the latest changes
git pull origin main

# Copy .env.production to .env if it doesn't exist
if [ ! -f .env ]; then
    cp .env.production .env
fi

# Create necessary directories
mkdir -p nginx/prod nginx/ssl nginx/certbot/conf nginx/certbot/www

# Build and start the containers
docker-compose -f docker-compose.prod.yml build
docker-compose -f docker-compose.prod.yml up -d

# Wait for the containers to start
sleep 10

# Install/update composer dependencies
docker-compose -f docker-compose.prod.yml exec app composer install --no-dev --optimize-autoloader

# Run database migrations
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Clear and cache routes, config, and views
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache

# Set proper permissions
docker-compose -f docker-compose.prod.yml exec app chown -R www-data:www-data storage bootstrap/cache

# Install and build frontend assets
docker-compose -f docker-compose.prod.yml exec app npm install
docker-compose -f docker-compose.prod.yml exec app npm run build

echo "Deployment completed successfully!" 