#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

echo "--- Stopping all services... ---"
docker compose -f docker-compose.prod.yml down

echo "--- Clearing frontend cache (preserving uploaded files)... ---"
# Only remove the public volume which contains compiled frontend assets
# Keep the storage volume which contains user-uploaded files
docker volume rm safepocket_app_public || true

echo "--- Building and starting all services... ---"
docker compose -f docker-compose.prod.yml up -d --build

echo "--- Running post-deployment tasks... ---"
# Wait a moment for the container to be ready
sleep 10

# Clear all caches first to ensure fresh configuration
docker compose -f docker-compose.prod.yml exec -T app php artisan config:clear
docker compose -f docker-compose.prod.yml exec -T app php artisan cache:clear
docker compose -f docker-compose.prod.yml exec -T app php artisan route:clear
docker compose -f docker-compose.prod.yml exec -T app php artisan view:clear

# Cache config with proper environment variables
docker compose -f docker-compose.prod.yml exec -T app php artisan config:cache

# Run storage:link command
docker compose -f docker-compose.prod.yml exec -T app php artisan storage:link

# import translations
docker compose -f docker-compose.prod.yml exec -T app php artisan translations:import

# Clear all caches again after translation import to ensure fresh translations are served
# The translations:import command clears translation caches, but we clear all caches to be safe
docker compose -f docker-compose.prod.yml exec -T app php artisan cache:clear

# Small delay to ensure cache clearing takes effect
sleep 2

echo "--- Deployment complete! ---"
echo "--- Note: Frontend cache cleared, uploaded files preserved ---"
