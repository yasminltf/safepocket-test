# SafePocket Production Deployment Guide

This guide covers the complete production deployment of SafePocket using Docker Compose with all necessary services and configurations.

## 🏗️ Architecture Overview

The production setup includes:

- **App Container**: Main Laravel application (PHP-FPM)
- **Queue Worker**: Background job processing
- **Scheduler**: Laravel cron job scheduler
- **Nginx**: Web server with SSL termination
- **MySQL**: Database with optimized configuration
- **Redis**: Caching and session storage
- **Certbot**: Automatic SSL certificate management
- **Backup Service**: Automated database backups
- **Log Rotation**: Automated log management

## 📋 Prerequisites

1. **Server Requirements**:
   - Linux server (Ubuntu 20.04+ recommended)
   - Minimum 2GB RAM, 20GB disk space
   - Docker and Docker Compose installed
   - Domain name pointing to your server

2. **Install Docker**:
   ```bash
   curl -fsSL https://get.docker.com -o get-docker.sh
   sudo sh get-docker.sh
   sudo usermod -aG docker $USER
   ```

3. **Install Docker Compose**:
   ```bash
   sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
   sudo chmod +x /usr/local/bin/docker-compose
   ```

   *Note: Modern Docker installations include Compose as `docker compose` command. You can also install Docker Desktop which includes Compose.*

## 🚀 Deployment Steps

### 1. Clone Repository
```bash
git clone https://github.com/your-repo/safepocket.git
cd safepocket
```

### 2. Environment Configuration
```bash
# Copy environment template
cp .env.production.example .env.production

# Edit with your actual values
nano .env.production

# The deployment script will copy .env.production to .env automatically
```

**Environment File Structure**:
- `.env.production.example` - Template (committed to git)
- `.env.production` - Your actual production values (NOT in git)
- `.env` - File Laravel reads (created from .env.production, NOT in git)

**Required Environment Variables**:
```env
APP_KEY=base64:YOUR_32_CHARACTER_APP_KEY_HERE
DB_PASSWORD=your_secure_database_password
DB_ROOT_PASSWORD=your_secure_root_password
REDIS_PASSWORD=your_secure_redis_password
```

### 3. Generate Application Key
```bash
# Generate a new application key
php artisan key:generate --show

# Or use this command to generate a base64 encoded key
openssl rand -base64 32
```

### 4. Deploy Application
```bash
# Make deployment script executable
chmod +x deploy.sh

# Run deployment
./deploy.sh
```

### 5. SSL Certificate Setup
```bash
# After deployment, set up SSL certificates
docker compose -f docker-compose.prod.yml exec certbot certbot certonly \
  --webroot \
  --webroot-path=/var/www/certbot \
  --email your-email@safepocket.eu \
  --agree-tos \
  --no-eff-email \
  -d safepocket.eu \
  -d www.safepocket.eu

# Restart nginx to load certificates
docker compose -f docker-compose.prod.yml restart webserver
```

## 🔧 Management Commands

### Container Management
```bash
# View container status
docker compose -f docker-compose.prod.yml ps

# View logs
docker compose -f docker-compose.prod.yml logs -f app
docker compose -f docker-compose.prod.yml logs -f webserver

# Restart services
docker compose -f docker-compose.prod.yml restart app
docker compose -f docker-compose.prod.yml restart webserver

# Execute commands in containers
docker compose -f docker-compose.prod.yml exec app php artisan migrate
docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
```

### Database Management
```bash
# Run migrations
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Access MySQL console
docker compose -f docker-compose.prod.yml exec mysql mysql -u root -p

# Manual backup
docker compose -f docker-compose.prod.yml exec backup /scripts/backup.sh
```

### Cache Management
```bash
# Clear all caches
docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
docker compose -f docker-compose.prod.yml exec app php artisan config:clear
docker compose -f docker-compose.prod.yml exec app php artisan view:clear

# Rebuild caches
docker compose -f docker-compose.prod.yml exec app php artisan config:cache
docker compose -f docker-compose.prod.yml exec app php artisan route:cache
docker compose -f docker-compose.prod.yml exec app php artisan view:cache
```

## 📊 Monitoring

### Health Check Script
```bash
# Make monitoring script executable
chmod +x monitor.sh

# Run health check
./monitor.sh
```

### Manual Health Checks
```bash
# Check container health
docker compose -f docker-compose.prod.yml exec app php -v
docker compose -f docker-compose.prod.yml exec mysql mysqladmin ping
docker compose -f docker-compose.prod.yml exec redis redis-cli ping

# Check application status
curl -I https://safepocket.eu
```

## 🔒 Security Features

### Implemented Security Measures
1. **Container Security**:
   - Non-root user in containers
   - Read-only volumes where possible
   - Network isolation

2. **Database Security**:
   - Root password protection
   - Limited network exposure (localhost only)
   - Regular automated backups

3. **Web Security**:
   - SSL/TLS encryption
   - Security headers in Nginx
   - HTTPS redirect

4. **Application Security**:
   - Production-optimized PHP configuration
   - Secure session settings
   - Error logging without exposure

## 📁 File Structure

```
safepocket/
├── docker/
│   ├── backup/scripts/        # Backup scripts
│   ├── entrypoint.sh         # Container entrypoint
│   ├── logrotate/            # Log rotation config
│   ├── mysql/init/           # MySQL initialization
│   └── php/                  # PHP configuration
├── nginx/
│   └── prod/                 # Nginx production config
├── docker-compose.prod.yml   # Production Docker Compose
├── Dockerfile.prod          # Production Dockerfile
├── deploy.sh               # Deployment script
├── monitor.sh             # Monitoring script
└── .env.production.example # Environment template
```

## 🔄 Updates and Maintenance

### Application Updates
```bash
# Pull latest code
git pull origin main

# Rebuild and restart
./deploy.sh
```

### System Maintenance
```bash
# Clean up Docker system
docker system prune -f

# Update containers
docker compose -f docker-compose.prod.yml pull
docker compose -f docker-compose.prod.yml up -d
```

### Backup Management
```bash
# View backups
ls -la backups/

# Restore from backup
gunzip backups/safepocket_backup_YYYYMMDD_HHMMSS.sql.gz
docker compose -f docker-compose.prod.yml exec -T mysql mysql -u root -p safepocket_production < backups/safepocket_backup_YYYYMMDD_HHMMSS.sql
```

## 🚨 Troubleshooting

### Common Issues

1. **Container Won't Start**:
   ```bash
   # Check logs
   docker compose -f docker-compose.prod.yml logs app
   
   # Check environment variables
   docker compose -f docker-compose.prod.yml config
   ```

2. **Database Connection Issues**:
   ```bash
   # Check MySQL container
   docker compose -f docker-compose.prod.yml exec mysql mysqladmin ping
   
   # Check environment variables
   echo $DB_PASSWORD
   ```

3. **SSL Certificate Issues**:
   ```bash
   # Check certificate files
   docker compose -f docker-compose.prod.yml exec webserver ls -la /etc/letsencrypt/live/safepocket.eu/
   
   # Renew certificates
   docker compose -f docker-compose.prod.yml exec certbot certbot renew
   ```

4. **Permission Issues**:
   ```bash
   # Fix Laravel permissions
   docker compose -f docker-compose.prod.yml exec app chown -R www:www storage bootstrap/cache
   docker compose -f docker-compose.prod.yml exec app chmod -R 775 storage bootstrap/cache
   ```

### Performance Tuning

1. **Database Optimization**:
   - Monitor slow query log: `docker compose -f docker-compose.prod.yml exec mysql tail -f /var/log/mysql/slow.log`
   - Adjust MySQL configuration in `docker-compose.prod.yml`

2. **Cache Optimization**:
   - Monitor Redis: `docker compose -f docker-compose.prod.yml exec redis redis-cli info memory`
   - Adjust Redis memory settings

3. **PHP Optimization**:
   - Monitor PHP-FPM: `docker compose -f docker-compose.prod.yml exec app php-fpm -t`
   - Adjust PHP configuration in `docker/php/php.ini`

## 📞 Support

For deployment issues:
1. Check the monitoring script output: `./monitor.sh`
2. Review container logs
3. Verify environment configuration
4. Check server resources (disk, memory, CPU)

Remember to:
- Keep regular backups
- Monitor SSL certificate expiry
- Update dependencies regularly
- Monitor application logs for errors 