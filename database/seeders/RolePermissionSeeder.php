<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $moderatorRole = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $supportRole = Role::firstOrCreate(['name' => 'support', 'guard_name' => 'web']);

        // Create permissions for User Management
        $userPermissions = [
            'view_user',
            'view_any_user',
            'create_user',
            'update_user',
            'delete_user',
            'delete_any_user',
            'restore_user',
            'restore_any_user',
            'force_delete_user',
            'force_delete_any_user',
            'replicate_user',
            'reorder_user',
        ];

        // Create permissions for Role Management
        $rolePermissions = [
            'view_role',
            'view_any_role',
            'create_role',
            'update_role',
            'delete_role',
            'delete_any_role',
            'restore_role',
            'restore_any_role',
            'force_delete_role',
            'force_delete_any_role',
            'replicate_role',
            'reorder_role',
        ];

        // Create permissions for Permission Management
        $permissionPermissions = [
            'view_permission',
            'view_any_permission',
            'create_permission',
            'update_permission',
            'delete_permission',
            'delete_any_permission',
            'restore_permission',
            'restore_any_permission',
            'force_delete_permission',
            'force_delete_any_permission',
            'replicate_permission',
            'reorder_permission',
        ];

        // Create permissions for all existing resources
        $resourcePermissions = [
            // Transaction permissions
            'view_transaction', 'view_any_transaction', 'create_transaction', 'update_transaction', 'delete_transaction', 'delete_any_transaction', 'restore_transaction', 'restore_any_transaction', 'force_delete_transaction', 'force_delete_any_transaction', 'replicate_transaction', 'reorder_transaction',
            // User Verification permissions
            'view_user_verification', 'view_any_user_verification', 'create_user_verification', 'update_user_verification', 'delete_user_verification', 'delete_any_user_verification', 'restore_user_verification', 'restore_any_user_verification', 'force_delete_user_verification', 'force_delete_any_user_verification', 'replicate_user_verification', 'reorder_user_verification',
            // Support Ticket permissions
            'view_support_ticket', 'view_any_support_ticket', 'create_support_ticket', 'update_support_ticket', 'delete_support_ticket', 'delete_any_support_ticket', 'restore_support_ticket', 'restore_any_support_ticket', 'force_delete_support_ticket', 'force_delete_any_support_ticket', 'replicate_support_ticket', 'reorder_support_ticket',
            // Bank Account permissions
            'view_bank_account', 'view_any_bank_account', 'create_bank_account', 'update_bank_account', 'delete_bank_account', 'delete_any_bank_account', 'restore_bank_account', 'restore_any_bank_account', 'force_delete_bank_account', 'force_delete_any_bank_account', 'replicate_bank_account', 'reorder_bank_account',
            // Wallet Transaction permissions
            'view_wallet_transaction', 'view_any_wallet_transaction', 'create_wallet_transaction', 'update_wallet_transaction', 'delete_wallet_transaction', 'delete_any_wallet_transaction', 'restore_wallet_transaction', 'restore_any_wallet_transaction', 'force_delete_wallet_transaction', 'force_delete_any_wallet_transaction', 'replicate_wallet_transaction', 'reorder_wallet_transaction',
            // Address permissions
            'view_address', 'view_any_address', 'create_address', 'update_address', 'delete_address', 'delete_any_address', 'restore_address', 'restore_any_address', 'force_delete_address', 'force_delete_any_address', 'replicate_address', 'reorder_address',
            // Notification permissions
            'view_notification', 'view_any_notification', 'create_notification', 'update_notification', 'delete_notification', 'delete_any_notification', 'restore_notification', 'restore_any_notification', 'force_delete_notification', 'force_delete_any_notification', 'replicate_notification', 'reorder_notification',
            // Country permissions
            'view_country', 'view_any_country', 'create_country', 'update_country', 'delete_country', 'delete_any_country', 'restore_country', 'restore_any_country', 'force_delete_country', 'force_delete_any_country', 'replicate_country', 'reorder_country',
            // Category permissions
            'view_category', 'view_any_category', 'create_category', 'update_category', 'delete_category', 'delete_any_category', 'restore_category', 'restore_any_category', 'force_delete_category', 'force_delete_any_category', 'replicate_category', 'reorder_category',
            // Nationality permissions
            'view_nationality', 'view_any_nationality', 'create_nationality', 'update_nationality', 'delete_nationality', 'delete_any_nationality', 'restore_nationality', 'restore_any_nationality', 'force_delete_nationality', 'force_delete_any_nationality', 'replicate_nationality', 'reorder_nationality',
        ];

        // Create all permissions
        $allPermissions = array_merge($userPermissions, $rolePermissions, $permissionPermissions, $resourcePermissions);
        
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $superAdminRole->givePermissionTo(Permission::all());
        
        $adminRole->givePermissionTo([
            'view_user', 'view_any_user', 'create_user', 'update_user', 'delete_user', 'delete_any_user',
            'view_role', 'view_any_role', 'create_role', 'update_role', 'delete_role', 'delete_any_role',
            'view_permission', 'view_any_permission',
            'view_transaction', 'view_any_transaction', 'update_transaction',
            'view_user_verification', 'view_any_user_verification', 'update_user_verification',
            'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
            'view_bank_account', 'view_any_bank_account',
            'view_wallet_transaction', 'view_any_wallet_transaction',
            'view_address', 'view_any_address',
            'view_notification', 'view_any_notification', 'create_notification',
            'view_country', 'view_any_country',
            'view_category', 'view_any_category', 'create_category', 'update_category', 'delete_category',
            'view_nationality', 'view_any_nationality', 'create_nationality', 'update_nationality', 'delete_nationality',
        ]);

        $moderatorRole->givePermissionTo([
            'view_user', 'view_any_user', 'update_user',
            'view_transaction', 'view_any_transaction', 'update_transaction',
            'view_user_verification', 'view_any_user_verification', 'update_user_verification',
            'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
            'view_bank_account', 'view_any_bank_account',
            'view_wallet_transaction', 'view_any_wallet_transaction',
            'view_address', 'view_any_address',
            'view_notification', 'view_any_notification',
            'view_country', 'view_any_country',
            'view_category', 'view_any_category',
            'view_nationality', 'view_any_nationality',
        ]);

        $supportRole->givePermissionTo([
            'view_user', 'view_any_user',
            'view_transaction', 'view_any_transaction',
            'view_user_verification', 'view_any_user_verification',
            'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
            'view_bank_account', 'view_any_bank_account',
            'view_wallet_transaction', 'view_any_wallet_transaction',
            'view_address', 'view_any_address',
            'view_notification', 'view_any_notification',
            'view_country', 'view_any_country',
            'view_category', 'view_any_category',
            'view_nationality', 'view_any_nationality',
        ]);

        // Assign super_admin role to existing admin user
        $adminUser = User::where('email', 'admin@safepocket.eu')->first();
        if ($adminUser) {
            $adminUser->assignRole('super_admin');
        }
    }
}