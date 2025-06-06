#!/bin/bash

# SafePocket Production Monitoring Script
# This script checks the health of all services and provides status information

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}✓${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

print_info() {
    echo -e "${BLUE}ℹ${NC} $1"
}

echo "🔍 SafePocket Production Health Check"
echo "====================================="

# Check Docker services
echo ""
print_info "Docker Services Status:"
docker-compose -f docker-compose.prod.yml ps

# Check container health
echo ""
print_info "Container Health Check:"

services=("app" "webserver" "mysql" "redis" "queue" "scheduler")
healthy_services=0
total_services=${#services[@]}

for service in "${services[@]}"; do
    if docker-compose -f docker-compose.prod.yml exec -T $service echo "OK" >/dev/null 2>&1; then
        print_status "$service is healthy"
        ((healthy_services++))
    else
        print_error "$service is not responding"
    fi
done

echo ""
print_info "Services Health: $healthy_services/$total_services healthy"

# Check disk usage
echo ""
print_info "Disk Usage:"
df -h | grep -E "Filesystem|/dev/"

# Check memory usage
echo ""
print_info "Memory Usage:"
free -h

# Check Docker volumes
echo ""
print_info "Docker Volume Usage:"
docker system df

# Check logs for errors (last 100 lines)
echo ""
print_info "Recent Error Logs (last 10 errors):"
docker-compose -f docker-compose.prod.yml logs --tail=100 app 2>/dev/null | grep -i error | tail -10 || echo "No recent errors found"

# Check SSL certificate expiry
echo ""
print_info "SSL Certificate Status:"
if [ -f nginx/certbot/conf/live/safepocket.eu/fullchain.pem ]; then
    cert_expiry=$(openssl x509 -enddate -noout -in nginx/certbot/conf/live/safepocket.eu/fullchain.pem | cut -d= -f2)
    echo "Certificate expires: $cert_expiry"
    
    # Check if certificate expires in 30 days
    if openssl x509 -checkend 2592000 -noout -in nginx/certbot/conf/live/safepocket.eu/fullchain.pem; then
        print_status "SSL certificate is valid"
    else
        print_warning "SSL certificate expires within 30 days"
    fi
else
    print_warning "SSL certificate not found"
fi

# Check database connections
echo ""
print_info "Database Connection Test:"
if docker-compose -f docker-compose.prod.yml exec -T app php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database OK';" 2>/dev/null | grep -q "Database OK"; then
    print_status "Database connection successful"
else
    print_error "Database connection failed"
fi

# Check Redis connection
echo ""
print_info "Redis Connection Test:"
if docker-compose -f docker-compose.prod.yml exec -T app php artisan tinker --execute="Redis::ping(); echo 'Redis OK';" 2>/dev/null | grep -q "Redis OK"; then
    print_status "Redis connection successful"
else
    print_error "Redis connection failed"
fi

# Check queue status
echo ""
print_info "Queue Status:"
queue_workers=$(docker-compose -f docker-compose.prod.yml exec -T queue ps aux 2>/dev/null | grep -c "queue:work" || echo "0")
if [ "$queue_workers" -gt 0 ]; then
    print_status "Queue workers running: $queue_workers"
else
    print_error "No queue workers found"
fi

# Check recent backups
echo ""
print_info "Backup Status:"
if [ -d "backups" ] && [ "$(ls -A backups 2>/dev/null)" ]; then
    latest_backup=$(ls -t backups/*.gz 2>/dev/null | head -1)
    if [ -n "$latest_backup" ]; then
        backup_date=$(stat -c %y "$latest_backup" 2>/dev/null | cut -d' ' -f1)
        print_status "Latest backup: $(basename "$latest_backup") ($backup_date)"
    else
        print_warning "No backup files found"
    fi
else
    print_warning "Backup directory not found or empty"
fi

# Overall health summary
echo ""
echo "=================================="
if [ $healthy_services -eq $total_services ]; then
    print_status "Overall Status: ALL SYSTEMS HEALTHY"
elif [ $healthy_services -gt $((total_services / 2)) ]; then
    print_warning "Overall Status: SOME ISSUES DETECTED"
else
    print_error "Overall Status: CRITICAL ISSUES DETECTED"
fi

echo ""
print_info "For detailed logs, run:"
echo "docker-compose -f docker-compose.prod.yml logs -f [service_name]" 