#!/bin/bash

# Production Admin Setup Script
# This script sets up the admin panel with proper roles and permissions

echo "🚀 Setting up admin panel for production..."

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: Please run this script from the Laravel project root directory"
    exit 1
fi

# Run the production admin setup seeder
echo "📋 Running ProductionAdminSetupSeeder..."
php artisan db:seed --class=ProductionAdminSetupSeeder

# Verify the setup
echo "✅ Verifying admin setup..."

# Check if super admin user exists
ADMIN_EXISTS=$(php artisan tinker --execute="echo App\Models\User::where('email', 'admin@safepocket.eu')->exists() ? 'true' : 'false';" | tail -1)

if [ "$ADMIN_EXISTS" = "true" ]; then
    echo "✅ Super admin user exists"
else
    echo "❌ Super admin user not found"
    exit 1
fi

# Check if super admin has role
HAS_ROLE=$(php artisan tinker --execute="echo App\Models\User::where('email', 'admin@safepocket.eu')->first()->hasRole('super_admin') ? 'true' : 'false';" | tail -1)

if [ "$HAS_ROLE" = "true" ]; then
    echo "✅ Super admin has super_admin role"
else
    echo "❌ Super admin does not have super_admin role"
    exit 1
fi

# Check if can access admin panel
CAN_ACCESS=$(php artisan tinker --execute="echo App\Models\User::where('email', 'admin@safepocket.eu')->first()->canAccessPanel(app('filament')->getDefaultPanel()) ? 'true' : 'false';" | tail -1)

if [ "$CAN_ACCESS" = "true" ]; then
    echo "✅ Super admin can access admin panel"
else
    echo "❌ Super admin cannot access admin panel"
    exit 1
fi

echo "🎉 Admin panel setup completed successfully!"
echo ""
echo "📝 Next steps:"
echo "1. Change the default admin password from '12345678' to a secure password"
echo "2. Update the admin email if needed"
echo "3. Access the admin panel at /admin"
echo "4. Create additional admin users as needed"
echo ""
echo "🔐 Default admin credentials:"
echo "Email: admin@safepocket.eu"
echo "Password: 12345678"
echo ""
echo "⚠️  IMPORTANT: Change the default password immediately after first login!"
