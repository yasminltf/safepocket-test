#!/bin/bash

# SafePocket Production Deployment Script
# Make script executable with: chmod +x deploy.sh

set -e

echo "🚀 Starting SafePocket deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

# Check if Docker and Docker Compose are installed
if ! command -v docker &> /dev/null; then
    print_error "Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if docker compose is available (modern syntax)
if ! docker compose version &> /dev/null; then
    print_error "Docker Compose is not available. Please install Docker Compose or update Docker."
    exit 1
fi

print_info "✓ Docker and Docker Compose are installed"

# Pull the latest changes
print_status "Pulling latest changes from repository..."
git pull origin master

# Environment setup
if [ ! -f .env ]; then
    if [ -f .env.production ]; then
        print_status "Copying .env.production to .env..."
        cp .env.production .env
    else
        print_warning ".env.production not found. Please create it based on .env.production.example"
        echo ""
        echo "Steps to create .env.production:"
        echo "1. cp .env.production.example .env.production"
        echo "2. Edit .env.production with your actual values"
        echo "3. Run this deployment script again"
        exit 1
    fi
else
    print_info "✓ .env file already exists"
    
    # Check if .env.production is newer than .env
    if [ -f .env.production ] && [ .env.production -nt .env ]; then
        print_warning ".env.production is newer than .env"
        read -p "Do you want to update .env from .env.production? (y/n): " UPDATE_ENV
        if [[ $UPDATE_ENV =~ ^[Yy]$ ]]; then
            cp .env.production .env
            print_status "✓ .env updated from .env.production"
        fi
    fi
fi

# Create necessary directories
print_status "Creating necessary directories..."
mkdir -p nginx/prod nginx/ssl nginx/certbot/conf nginx/certbot/www backups
mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views
mkdir -p bootstrap/cache

# Set permissions for Laravel directories
chmod -R 775 storage bootstrap/cache

# Make scripts executable
chmod +x docker/entrypoint.sh
chmod +x docker/backup/scripts/backup.sh

# Check if .env has required variables
print_status "Checking environment configuration..."
if ! grep -q "DB_PASSWORD=" .env || ! grep -q "REDIS_PASSWORD=" .env; then
    print_error "Please set DB_PASSWORD and REDIS_PASSWORD in your .env file"
    exit 1
fi

# Stop existing containers if running
print_status "Stopping existing containers..."
docker compose -f docker-compose.prod.yml down --remove-orphans || true

# Build and start the containers
print_status "Building Docker images..."
docker compose -f docker-compose.prod.yml build --no-cache

print_status "Starting containers..."
docker compose -f docker-compose.prod.yml up -d

# Wait for containers to be healthy
print_status "Waiting for containers to be ready..."
sleep 30

# Check container health
print_status "Checking container health..."
for service in app mysql redis; do
    if ! docker compose -f docker-compose.prod.yml exec -T $service echo "OK" >/dev/null 2>&1; then
        print_error "Service $service is not running properly"
        docker compose -f docker-compose.prod.yml logs $service
        exit 1
    fi
done

print_status "All containers are running successfully!"

# SSL Certificate setup (only run this manually when needed)
print_warning "To set up SSL certificates, run the following command manually:"
echo "docker compose -f docker-compose.prod.yml exec certbot certbot certonly --webroot --webroot-path=/var/www/certbot --email your-email@safepocket.eu --agree-tos --no-eff-email -d safepocket.eu -d www.safepocket.eu"

# Show container status
print_status "Container status:"
docker compose -f docker-compose.prod.yml ps

# Show logs
print_status "Recent logs:"
docker compose -f docker-compose.prod.yml logs --tail=20 app

# Useful commands reminder
echo ""
print_status "Deployment completed successfully! 🎉"
echo ""
echo "Useful commands:"
echo "• View logs: docker compose -f docker-compose.prod.yml logs -f [service_name]"
echo "• Execute commands: docker compose -f docker-compose.prod.yml exec app php artisan [command]"
echo "• Restart services: docker compose -f docker-compose.prod.yml restart [service_name]"
echo "• Stop all: docker compose -f docker-compose.prod.yml down"
echo "• Database backup: docker compose -f docker-compose.prod.yml exec backup /scripts/backup.sh"
echo ""
print_warning "Don't forget to:"
echo "1. Set up SSL certificates using the command shown above"
echo "2. Configure your domain DNS to point to this server"
echo "3. Update your .env.production file with correct values"
echo "4. Test the application at https://safepocket.eu" 