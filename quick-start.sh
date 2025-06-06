#!/bin/bash

# SafePocket Quick Start Script
# This script helps you set up SafePocket for production quickly

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

print_header() {
    echo -e "${BLUE}"
    echo "╔══════════════════════════════════════════════════════════════════════════════════════╗"
    echo "║                             🚀 SafePocket Quick Start                                ║"
    echo "║                        Production Deployment Setup                                  ║"
    echo "╚══════════════════════════════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

print_step() {
    echo -e "\n${GREEN}[STEP $1]${NC} $2"
}

print_info() {
    echo -e "${BLUE}ℹ${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

# Function to generate secure password
generate_password() {
    openssl rand -base64 32 | tr -d "=+/" | cut -c1-25
}

# Function to generate Laravel app key
generate_app_key() {
    echo "base64:$(openssl rand -base64 32)"
}

print_header

# Check prerequisites
print_step "1" "Checking Prerequisites"

if ! command -v docker &> /dev/null; then
    print_error "Docker is not installed. Please install Docker first."
    echo "Run: curl -fsSL https://get.docker.com -o get-docker.sh && sudo sh get-docker.sh"
    exit 1
fi

if ! docker compose version &> /dev/null; then
    print_error "Docker Compose is not available. Please install Docker Compose or update Docker."
    echo "Please install Docker Compose from: https://docs.docker.com/compose/install/"
    exit 1
fi

print_info "✓ Docker and Docker Compose are installed"

# Environment setup
print_step "2" "Environment Configuration"

if [ ! -f .env.production ]; then
    print_info "Creating production environment file..."
    cp .env.production.example .env.production
    
    # Collect user input
    echo ""
    read -p "Enter your domain name (e.g., safepocket.eu): " DOMAIN_NAME
    read -p "Enter your email for SSL certificates: " SSL_EMAIL
    
    # Generate secure passwords
    DB_PASSWORD=$(generate_password)
    DB_ROOT_PASSWORD=$(generate_password)
    REDIS_PASSWORD=$(generate_password)
    APP_KEY=$(generate_app_key)
    
    # Update .env.production file
    sed -i.bak "s|APP_KEY=base64:YOUR_32_CHARACTER_APP_KEY_HERE|APP_KEY=$APP_KEY|g" .env.production
    sed -i.bak "s|APP_URL=https://safepocket.eu|APP_URL=https://$DOMAIN_NAME|g" .env.production
    sed -i.bak "s|your_secure_database_password|$DB_PASSWORD|g" .env.production
    sed -i.bak "s|your_secure_root_password|$DB_ROOT_PASSWORD|g" .env.production
    sed -i.bak "s|your_secure_redis_password|$REDIS_PASSWORD|g" .env.production
    sed -i.bak "s|your-email@safepocket.eu|$SSL_EMAIL|g" .env.production
    sed -i.bak "s|safepocket.eu|$DOMAIN_NAME|g" .env.production
    
    # Update nginx configuration
    if [ -f nginx/prod/app.conf ]; then
        sed -i.bak "s|safepocket.eu|$DOMAIN_NAME|g" nginx/prod/app.conf
        sed -i.bak "s|www.safepocket.eu|www.$DOMAIN_NAME|g" nginx/prod/app.conf
    fi
    
    # Update SSL email in certbot
    sed -i.bak "s|your-email@safepocket.eu|$SSL_EMAIL|g" docker-compose.prod.yml
    
    # Clean up backup files
    rm -f .env.production.bak nginx/prod/app.conf.bak docker-compose.prod.yml.bak
    
    print_info "✓ Environment file created with secure passwords"
    echo ""
    print_warning "IMPORTANT: Save these credentials securely!"
    echo "Database Password: $DB_PASSWORD"
    echo "Database Root Password: $DB_ROOT_PASSWORD"
    echo "Redis Password: $REDIS_PASSWORD"
    echo ""
    
    # Copy to .env for Laravel to use
    cp .env.production .env
    print_info "✓ .env file created from .env.production"
else
    print_info "✓ Production environment file already exists"
    
    # Ensure .env exists
    if [ ! -f .env ]; then
        cp .env.production .env
        print_info "✓ .env file created from .env.production"
    fi
fi

# Create necessary directories
print_step "3" "Creating Directory Structure"
mkdir -p nginx/prod nginx/ssl nginx/certbot/conf nginx/certbot/www backups
mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views
mkdir -p bootstrap/cache
print_info "✓ Directory structure created"

# Set permissions
print_step "4" "Setting Permissions"
chmod -R 775 storage bootstrap/cache
chmod +x deploy.sh monitor.sh docker/entrypoint.sh docker/backup/scripts/backup.sh
print_info "✓ Permissions set correctly"

# Deploy application
print_step "5" "Deploying Application"
echo ""
read -p "Do you want to deploy the application now? (y/n): " DEPLOY_NOW

if [[ $DEPLOY_NOW =~ ^[Yy]$ ]]; then
    print_info "Starting deployment..."
    ./deploy.sh
    
    print_step "6" "SSL Certificate Setup"
    echo ""
    read -p "Do you want to set up SSL certificates now? (y/n): " SSL_NOW
    
    if [[ $SSL_NOW =~ ^[Yy]$ ]]; then
        # Extract domain from environment
        DOMAIN=$(grep APP_URL .env.production | cut -d'=' -f2 | sed 's|https://||')
        EMAIL=$(grep MAIL_FROM_ADDRESS .env.production | cut -d'=' -f2)
        
        print_info "Setting up SSL certificates for $DOMAIN..."
        docker compose -f docker-compose.prod.yml exec certbot certbot certonly \
            --webroot \
            --webroot-path=/var/www/certbot \
            --email $EMAIL \
            --agree-tos \
            --no-eff-email \
            -d $DOMAIN \
            -d www.$DOMAIN
        
        print_info "Restarting nginx to load certificates..."
        docker compose -f docker-compose.prod.yml restart webserver
    fi
else
    print_info "Deployment skipped. Run './deploy.sh' when ready."
fi

# Final instructions
print_step "FINAL" "Setup Complete!"
echo ""
print_info "Your SafePocket application is ready!"
echo ""
print_warning "Next steps:"
echo "1. Point your domain DNS to this server's IP address"
echo "2. If you skipped SSL setup, run the SSL certificate command from DEPLOYMENT.md"
echo "3. Test your application at your domain"
echo "4. Set up monitoring with './monitor.sh'"
echo ""
print_info "Useful commands:"
echo "• Check status: docker compose -f docker-compose.prod.yml ps"
echo "• View logs: docker compose -f docker-compose.prod.yml logs -f app"
echo "• Health check: ./monitor.sh"
echo "• View deployment guide: cat DEPLOYMENT.md"
echo ""
print_info "🎉 SafePocket is ready for production!" 