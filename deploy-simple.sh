#!/bin/bash

# Simple Production Deployment Script for SafePocket
# This script works with bind mounts for easy deployments

set -e

echo "🚀 Starting SafePocket deployment..."

# Function to print colored output
print_info() {
    echo -e "\033[36m[INFO]\033[0m $1"
}

print_success() {
    echo -e "\033[32m[SUCCESS]\033[0m $1"
}

print_error() {
    echo -e "\033[31m[ERROR]\033[0m $1"
}

# Check if running as root or with sudo
if [ "$EUID" -ne 0 ]; then
    print_error "Please run as root or with sudo"
    exit 1
fi

# Ensure we're in the correct directory
if [ ! -f "docker-compose.prod.yml" ]; then
    print_error "docker-compose.prod.yml not found. Are you in the right directory?"
    exit 1
fi

# 1. Pull latest code
print_info "Pulling latest code from git..."
git pull origin master

# 2. Copy environment file if it doesn't exist
if [ ! -f ".env" ]; then
    print_info "Copying .env.production to .env..."
    cp .env.production .env
fi

# 3. Install/update dependencies (if needed)
print_info "Updating dependencies in containers..."

# 4. Build frontend assets in container
print_info "Building frontend assets..."
docker compose -f docker-compose.prod.yml exec app npm install
docker compose -f docker-compose.prod.yml exec app npm run build

# 5. Run Laravel optimizations
print_info "Running Laravel optimizations..."
docker compose -f docker-compose.prod.yml exec app php artisan config:clear
docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
docker compose -f docker-compose.prod.yml exec app php artisan view:clear
docker compose -f docker-compose.prod.yml exec app php artisan route:clear

# 6. Run migrations
print_info "Running database migrations..."
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force

# 7. Cache configurations
print_info "Caching configurations..."
docker compose -f docker-compose.prod.yml exec app php artisan config:cache
docker compose -f docker-compose.prod.yml exec app php artisan route:cache
docker compose -f docker-compose.prod.yml exec app php artisan view:cache

# 8. Set proper permissions
print_info "Setting proper permissions..."
chown -R 1000:1000 storage bootstrap/cache
chmod -R 755 storage bootstrap/cache

# 9. Restart services to pick up changes
print_info "Restarting application services..."
docker compose -f docker-compose.prod.yml restart app queue scheduler

print_success "🎉 Deployment completed successfully!"
print_info "Application is now running at: http://$(hostname -I | awk '{print $1}')"

# Optional: Show service status
print_info "Service status:"
docker compose -f docker-compose.prod.yml ps 