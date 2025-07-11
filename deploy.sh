#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

echo "--- Stopping all services... ---"
docker-compose -f docker-compose.prod.yml down

echo "--- Destroying stale asset volume... ---"
# Use '|| true' to prevent an error if the volume doesn't exist on the first run
docker volume rm safepocket_app_public || true

echo "--- Building and starting all services... ---"
docker-compose -f docker-compose.prod.yml up -d --build

echo "--- Deployment complete! ---"