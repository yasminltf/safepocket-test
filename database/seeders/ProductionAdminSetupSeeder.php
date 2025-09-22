<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProductionAdminSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Setting up production admin configuration...');

        // Step 1: Clean up any existing roles and permissions with wrong guards
        $this->cleanupGuards();

        // Step 2: Create roles
        $this->createRoles();

        // Step 3: Create permissions
        $this->createPermissions();

        // Step 4: Assign permissions to roles
        $this->assignPermissionsToRoles();

        // Step 5: Create/update super admin user
        $this->createSuperAdminUser();

        // Step 6: Assign super admin role
        $this->assignSuperAdminRole();

        $this->command->info('Production admin setup completed successfully!');
    }

    private function cleanupGuards(): void
    {
        $this->command->info('Cleaning up guard mismatches...');

        // Remove roles with 'admin' guard
        Role::where('guard_name', 'admin')->delete();
        
        // Remove permissions with 'admin' guard
        Permission::where('guard_name', 'admin')->delete();

        $this->command->info('Guard cleanup completed.');
    }

    private function createRoles(): void
    {
        $this->command->info('Creating roles...');

        $roles = [
            'super_admin' => 'Super Administrator - Full access to everything',
            'admin' => 'Administrator - High-level access to most resources',
            'moderator' => 'Moderator - Content moderation and user management',
            'accountant' => 'Accountant - Financial data and transaction access',
            'support' => 'Support - Customer support and ticket management',
        ];

        foreach ($roles as $name => $description) {
            Role::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        $this->command->info('Roles created successfully.');
    }

    private function createPermissions(): void
    {
        $this->command->info('Creating permissions...');

        // Create Shield-specific permissions
        $shieldPermissions = [
            'view_shield_role',
            'view_any_shield_role',
            'create_shield_role',
            'update_shield_role',
            'delete_shield_role',
            'delete_any_shield_role',
            'restore_shield_role',
            'restore_any_shield_role',
            'force_delete_shield_role',
            'force_delete_any_shield_role',
            'replicate_shield_role',
            'reorder_shield_role',
        ];

        foreach ($shieldPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create basic role and permission management permissions
        $basicPermissions = [
            'view_role', 'view_any_role', 'create_role', 'update_role', 'delete_role', 'delete_any_role',
            'restore_role', 'restore_any_role', 'force_delete_role', 'force_delete_any_role',
            'replicate_role', 'reorder_role',
            'view_permission', 'view_any_permission', 'create_permission', 'update_permission',
            'delete_permission', 'delete_any_permission', 'restore_permission', 'restore_any_permission',
            'force_delete_permission', 'force_delete_any_permission', 'replicate_permission', 'reorder_permission',
        ];

        foreach ($basicPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create user management permissions
        $userPermissions = [
            'view_user', 'view_any_user', 'create_user', 'update_user', 'delete_user', 'delete_any_user',
            'restore_user', 'restore_any_user', 'force_delete_user', 'force_delete_any_user',
            'replicate_user', 'reorder_user',
        ];

        foreach ($userPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $this->command->info('Permissions created successfully.');
    }

    private function assignPermissionsToRoles(): void
    {
        $this->command->info('Assigning permissions to roles...');

        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $moderatorRole = Role::where('name', 'moderator')->first();
        $supportRole = Role::where('name', 'support')->first();

        // Super Admin gets ALL permissions
        $allPermissions = Permission::all();
        $superAdminRole->syncPermissions($allPermissions);

        // Admin role permissions
        $adminPermissions = [
            'view_user', 'view_any_user', 'create_user', 'update_user', 'delete_user', 'delete_any_user',
            'view_role', 'view_any_role', 'create_role', 'update_role', 'delete_role', 'delete_any_role',
            'view_permission', 'view_any_permission',
            'view_shield_role', 'view_any_shield_role', 'create_shield_role', 'update_shield_role',
            'delete_shield_role', 'delete_any_shield_role',
            // Add other resource permissions as needed
        ];
        $adminRole->syncPermissions($adminPermissions);

        // Moderator role permissions
        $moderatorPermissions = [
            'view_user', 'view_any_user', 'update_user',
            'view_role', 'view_any_role',
            'view_permission', 'view_any_permission',
            'view_shield_role', 'view_any_shield_role',
            // Add other resource permissions as needed
        ];
        $moderatorRole->syncPermissions($moderatorPermissions);

        // Support role permissions
        $supportPermissions = [
            'view_user', 'view_any_user',
            'view_role', 'view_any_role',
            'view_permission', 'view_any_permission',
            'view_shield_role', 'view_any_shield_role',
            // Add other resource permissions as needed
        ];
        $supportRole->syncPermissions($supportPermissions);

        $this->command->info('Permissions assigned to roles successfully.');
    }

    private function createSuperAdminUser(): void
    {
        $this->command->info('Creating/updating super admin user...');

        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@safepocket.eu'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'email' => 'admin@safepocket.eu',
                'password' => Hash::make('12345678'), // Change this in production!
                'is_admin' => true,
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );

        $this->command->info('Super admin user created/updated successfully.');
    }

    private function assignSuperAdminRole(): void
    {
        $this->command->info('Assigning super admin role...');

        $superAdmin = User::where('email', 'admin@safepocket.eu')->first();
        $superAdminRole = Role::where('name', 'super_admin')->first();

        if ($superAdmin && $superAdminRole) {
            // Remove all existing roles first
            $superAdmin->syncRoles([]);
            
            // Assign super admin role
            $superAdmin->assignRole($superAdminRole);
            
            $this->command->info('Super admin role assigned successfully.');
        } else {
            $this->command->error('Failed to assign super admin role - user or role not found.');
        }
    }
}
