# Environment Configuration Guide

## 📁 Environment File Structure

SafePocket uses a three-file approach for environment management:

```
.env.production.example  ← Template file (in git)
         ↓ copy & edit
.env.production         ← Your actual values (NOT in git)  
         ↓ auto-copied by deploy script
.env                   ← Laravel reads this (NOT in git)
```

## 🔧 Setup Process

### 1. Create Your Production Environment
```bash
# Copy the template
cp .env.production.example .env.production

# Edit with your actual values
nano .env.production
```

### 2. Required Values to Update
```env
# Generate a new app key
APP_KEY=base64:YOUR_32_CHARACTER_APP_KEY_HERE

# Set strong passwords
DB_PASSWORD=your_secure_database_password
DB_ROOT_PASSWORD=your_secure_root_password
REDIS_PASSWORD=your_secure_redis_password

# Update domain
APP_URL=https://yourdomain.com

# Set your email for SSL
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

### 3. Generate Secure Values
```bash
# Generate Laravel app key
php artisan key:generate --show
# OR
echo "base64:$(openssl rand -base64 32)"

# Generate secure passwords
openssl rand -base64 32 | tr -d "=+/" | cut -c1-25
```

## 🚀 Deployment Workflow

The deployment scripts handle the environment file automatically:

1. **Quick Start**: `./quick-start.sh`
   - Creates `.env.production` with generated values
   - Copies to `.env` automatically

2. **Manual Deployment**: `./deploy.sh`
   - Checks for `.env.production`
   - Copies to `.env` if newer
   - Prompts for updates

## 🔒 Security Notes

### ✅ What's Safe (in git):
- `.env.production.example` - Template with placeholder values

### ❌ Never Commit (ignored by git):
- `.env` - Laravel's environment file
- `.env.production` - Your actual production values
- `.env.*` - Any other environment files

### 🔐 Best Practices:
1. **Keep `.env.production` secure** - This contains your actual passwords
2. **Use strong passwords** - Generate them randomly
3. **Backup your `.env.production`** - Store it securely outside the repository
4. **Regular rotation** - Change passwords periodically

## 🛠 Management Commands

```bash
# Check current environment
grep APP_ENV .env

# Update from .env.production
cp .env.production .env

# Generate new app key
docker-compose -f docker-compose.prod.yml exec app php artisan key:generate

# Clear config cache after env changes
docker-compose -f docker-compose.prod.yml exec app php artisan config:clear
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
```

## 🚨 Troubleshooting

### Environment File Not Found
```bash
# If .env is missing
cp .env.production .env

# If .env.production is missing
cp .env.production.example .env.production
# Then edit .env.production with your values
```

### Configuration Cache Issues
```bash
# Clear all caches
docker-compose -f docker-compose.prod.yml exec app php artisan config:clear
docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear
```

### Permission Issues
```bash
# Fix file permissions
chmod 644 .env .env.production
```

This approach ensures:
- ✅ Laravel finds the environment file (`.env`)
- ✅ Your secrets stay out of git
- ✅ Easy updates and deployments
- ✅ Clear separation of template vs actual values 