#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

echo "--- Stopping all services... ---"
docker compose -f docker-compose.prod.yml down

echo "--- Destroying stale asset volumes... ---"
# Use '|| true' to prevent an error if the volume doesn't exist on the first run
docker volume rm safepocket_app_public || true
docker volume rm safepocket_app_storage || true

echo "--- Building and starting all services... ---"
docker compose -f docker-compose.prod.yml up -d --build

echo "--- Running post-deployment tasks... ---"
# Wait a moment for the container to be ready
sleep 10

# Run storage:link command
docker compose -f docker-compose.prod.yml exec -T app php artisan storage:link

echo "--- Deployment complete! ---"