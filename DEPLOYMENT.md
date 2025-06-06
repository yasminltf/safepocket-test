# SafePocket Production Deployment Guide

This guide covers deploying SafePocket to production using Docker Compose with bind mounts for easy updates.

## Architecture Overview

The production setup includes:
- **App Container**: PHP-FPM with Laravel application (bind mounted)
- **Queue Worker**: Background job processing 
- **Scheduler**: Laravel task scheduler
- **Nginx**: Web server and reverse proxy
- **MySQL**: Database
- **Redis**: Cache and session store
- **Certbot**: SSL certificate management
- **Backup**: Automated database backups
- **Log Rotation**: Log management

## Quick Deployment

### Prerequisites

1. **Server Requirements**:
   - Ubuntu/Debian server with root access
   - Docker and Docker Compose installed
   - At least 2GB RAM, 20GB disk space
   - Domain name pointing to your server

2. **Install Dependencies**:
```bash
# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Install Docker Compose
sudo apt-get update
sudo apt-get install docker-compose-plugin
```

### Initial Setup

1. **Clone the repository**:
```bash
git clone https://github.com/your-org/safepocket.git
cd safepocket
```

2. **Create production environment file**:
```bash
cp .env.production.example .env.production
```

3. **Edit environment variables**:
```bash
nano .env.production
```

Required settings:
- `APP_URL`: Your domain (e.g., `https://safepocket.eu`)
- `DB_ROOT_PASSWORD`: Strong MySQL root password
- `DB_PASSWORD`: MySQL application password  
- `REDIS_PASSWORD`: Redis password
- Database credentials
- Mail settings

4. **Start the application**:
```bash
sudo docker compose -f docker-compose.prod.yml up -d
```

5. **Run initial setup**:
```bash
# Copy environment file
sudo cp .env.production .env

# Install dependencies and build assets
sudo docker compose -f docker-compose.prod.yml exec app composer install --optimize-autoloader --no-dev
sudo docker compose -f docker-compose.prod.yml exec app npm install
sudo docker compose -f docker-compose.prod.yml exec app npm run build

# Generate application key
sudo docker compose -f docker-compose.prod.yml exec app php artisan key:generate

# Run migrations
sudo docker compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Cache configurations
sudo docker compose -f docker-compose.prod.yml exec app php artisan config:cache
sudo docker compose -f docker-compose.prod.yml exec app php artisan route:cache
sudo docker compose -f docker-compose.prod.yml exec app php artisan view:cache

# Set permissions
sudo chown -R 1000:1000 storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache
```

## Easy Deployments with Bind Mounts

The new setup uses bind mounts, which means your entire application directory is mounted into the containers. This makes deployments extremely simple:

### Simple Deployment Process

1. **Use the automated script**:
```bash
sudo ./deploy-simple.sh
```

Or manually:

2. **Pull latest code**:
```bash
git pull origin master
```

3. **Update dependencies and rebuild assets**:
```bash
sudo docker compose -f docker-compose.prod.yml exec app npm install
sudo docker compose -f docker-compose.prod.yml exec app npm run build
```

4. **Run Laravel commands**:
```bash
sudo docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
sudo docker compose -f docker-compose.prod.yml exec app php artisan config:cache
sudo docker compose -f docker-compose.prod.yml exec app php artisan route:cache
sudo docker compose -f docker-compose.prod.yml exec app php artisan view:cache
```

5. **Restart services** (optional, only if needed):
```bash
sudo docker compose -f docker-compose.prod.yml restart app queue scheduler
```

### Benefits of Bind Mount Approach

- ✅ **Instant deployments**: Just `git pull` and restart
- ✅ **No rebuilding**: Changes are immediately available
- ✅ **Live debugging**: Can edit files directly on server if needed
- ✅ **Faster CI/CD**: No Docker image building required
- ✅ **Easy rollbacks**: Use git to rollback changes

### Files Excluded from Container

The following directories are excluded via anonymous volumes:
- `node_modules/` - Prevents conflicts with container's node_modules
- `.git/` - Reduces container size and improves performance

## SSL Configuration

### Automatic SSL with Let's Encrypt

1. **Update your domain in nginx config**:
```bash
nano nginx/prod/default.conf
```

2. **Get SSL certificate**:
```bash
sudo docker compose -f docker-compose.prod.yml exec certbot certbot certonly --webroot --webroot-path=/var/www/certbot -d your-domain.com
```

3. **Enable SSL in nginx** (uncomment SSL sections in nginx config)

4. **Restart nginx**:
```bash
sudo docker compose -f docker-compose.prod.yml restart webserver
```

## Monitoring and Maintenance

### Check Application Status
```bash
sudo docker compose -f docker-compose.prod.yml ps
sudo docker compose -f docker-compose.prod.yml logs app
```

### Database Backups
Automated daily backups are stored in `./backups/`:
```bash
sudo docker compose -f docker-compose.prod.yml logs backup
```

### Manual Backup
```bash
sudo docker compose -f docker-compose.prod.yml exec mysql mysqldump -u root -p safepocket > backup-$(date +%Y%m%d).sql
```

### Performance Monitoring
```bash
# View resource usage
sudo docker stats

# View logs
sudo docker compose -f docker-compose.prod.yml logs -f app
sudo docker compose -f docker-compose.prod.yml logs -f webserver
```

## Troubleshooting

### Common Issues

1. **Permission errors**:
```bash
sudo chown -R 1000:1000 storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache
```

2. **Application key missing**:
```bash
sudo docker compose -f docker-compose.prod.yml exec app php artisan key:generate
```

3. **Cache issues**:
```bash
sudo docker compose -f docker-compose.prod.yml exec app php artisan config:clear
sudo docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
```

4. **Frontend assets not loading**:
```bash
sudo docker compose -f docker-compose.prod.yml exec app npm run build
```

### Service Management

```bash
# Start all services
sudo docker compose -f docker-compose.prod.yml up -d

# Stop all services  
sudo docker compose -f docker-compose.prod.yml down

# Restart specific service
sudo docker compose -f docker-compose.prod.yml restart app

# View service logs
sudo docker compose -f docker-compose.prod.yml logs -f app
```

## Security Considerations

- Database and Redis are only accessible from localhost
- All containers run as non-root users
- SSL/TLS encryption enabled
- Regular security updates via automated backups
- Environment variables are properly secured

## Performance Optimization

- **OPcache enabled** for PHP
- **Redis caching** for sessions and cache
- **Asset optimization** with Vite
- **Database optimization** with proper indexes
- **Log rotation** to prevent disk space issues

For additional help, see the monitoring script: `./monitor.sh` 