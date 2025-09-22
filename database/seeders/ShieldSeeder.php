<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createRolesWithPermissions();
        $this->createDirectPermissions();

        $this->command->info('Shield Seeding Completed.');
    }

    protected function createRolesWithPermissions(): void
    {
        $rolesWithPermissions = [
            [
                'name' => 'super_admin',
                'guard_name' => 'web',
                'permissions' => [
                    // Role management
                    'view_role', 'view_any_role', 'create_role', 'update_role', 'delete_role', 'delete_any_role',
                    'restore_role', 'restore_any_role', 'force_delete_role', 'force_delete_any_role',
                    'replicate_role', 'reorder_role',
                    
                    // User management
                    'view_user', 'view_any_user', 'create_user', 'update_user', 'delete_user', 'delete_any_user',
                    'restore_user', 'restore_any_user', 'force_delete_user', 'force_delete_any_user',
                    'replicate_user', 'reorder_user',
                    
                    // User verification
                    'view_user_verification', 'view_any_user_verification', 'create_user_verification', 'update_user_verification',
                    'restore_user_verification', 'restore_any_user_verification', 'replicate_user_verification', 'reorder_user_verification',
                    'delete_user_verification', 'delete_any_user_verification', 'force_delete_user_verification', 'force_delete_any_user_verification',
                    
                    // Transaction management
                    'view_transaction', 'view_any_transaction', 'create_transaction', 'update_transaction', 'delete_transaction', 'delete_any_transaction',
                    'restore_transaction', 'restore_any_transaction', 'force_delete_transaction', 'force_delete_any_transaction',
                    'replicate_transaction', 'reorder_transaction',
                    
                    // Support ticket management
                    'view_support_ticket', 'view_any_support_ticket', 'create_support_ticket', 'update_support_ticket', 'delete_support_ticket', 'delete_any_support_ticket',
                    'restore_support_ticket', 'restore_any_support_ticket', 'force_delete_support_ticket', 'force_delete_any_support_ticket',
                    'replicate_support_ticket', 'reorder_support_ticket',
                    
                    // Bank account management
                    'view_bank_account', 'view_any_bank_account', 'create_bank_account', 'update_bank_account', 'delete_bank_account', 'delete_any_bank_account',
                    'restore_bank_account', 'restore_any_bank_account', 'force_delete_bank_account', 'force_delete_any_bank_account',
                    'replicate_bank_account', 'reorder_bank_account',
                    
                    // Wallet transaction management
                    'view_wallet_transaction', 'view_any_wallet_transaction', 'create_wallet_transaction', 'update_wallet_transaction', 'delete_wallet_transaction', 'delete_any_wallet_transaction',
                    'restore_wallet_transaction', 'restore_any_wallet_transaction', 'force_delete_wallet_transaction', 'force_delete_any_wallet_transaction',
                    'replicate_wallet_transaction', 'reorder_wallet_transaction',
                    
                    // Address management
                    'view_address', 'view_any_address', 'create_address', 'update_address', 'delete_address', 'delete_any_address',
                    'restore_address', 'restore_any_address', 'force_delete_address', 'force_delete_any_address',
                    'replicate_address', 'reorder_address',
                    
                    // Notification management
                    'view_notification', 'view_any_notification', 'create_notification', 'update_notification', 'delete_notification', 'delete_any_notification',
                    'restore_notification', 'restore_any_notification', 'force_delete_notification', 'force_delete_any_notification',
                    'replicate_notification', 'reorder_notification',
                    
                    // Country management
                    'view_country', 'view_any_country', 'create_country', 'update_country', 'delete_country', 'delete_any_country',
                    'restore_country', 'restore_any_country', 'force_delete_country', 'force_delete_any_country',
                    'replicate_country', 'reorder_country',
                    
                    // Category management
                    'view_category', 'view_any_category', 'create_category', 'update_category', 'delete_category', 'delete_any_category',
                    'restore_category', 'restore_any_category', 'force_delete_category', 'force_delete_any_category',
                    'replicate_category', 'reorder_category',
                    
                    // Nationality management
                    'view_nationality', 'view_any_nationality', 'create_nationality', 'update_nationality', 'delete_nationality', 'delete_any_nationality',
                    'restore_nationality', 'restore_any_nationality', 'force_delete_nationality', 'force_delete_any_nationality',
                    'replicate_nationality', 'reorder_nationality',
                    
                    // Dispute management
                    'view_dispute', 'view_any_dispute', 'create_dispute', 'update_dispute', 'delete_dispute', 'delete_any_dispute',
                    'restore_dispute', 'restore_any_dispute', 'force_delete_dispute', 'force_delete_any_dispute',
                    'replicate_dispute', 'reorder_dispute',
                    
                    // Wallet invoice management
                    'view_wallet_invoice', 'view_any_wallet_invoice', 'create_wallet_invoice', 'update_wallet_invoice', 'delete_wallet_invoice', 'delete_any_wallet_invoice',
                    'restore_wallet_invoice', 'restore_any_wallet_invoice', 'force_delete_wallet_invoice', 'force_delete_any_wallet_invoice',
                    'replicate_wallet_invoice', 'reorder_wallet_invoice',
                    
                    // Commission config management
                    'view_commission_config', 'view_any_commission_config', 'create_commission_config', 'update_commission_config', 'delete_commission_config', 'delete_any_commission_config',
                    'restore_commission_config', 'restore_any_commission_config', 'force_delete_commission_config', 'force_delete_any_commission_config',
                    'replicate_commission_config', 'reorder_commission_config',
                    
                    // Fee deduction config management
                    'view_fee_deduction_config', 'view_any_fee_deduction_config', 'create_fee_deduction_config', 'update_fee_deduction_config', 'delete_fee_deduction_config', 'delete_any_fee_deduction_config',
                    'restore_fee_deduction_config', 'restore_any_fee_deduction_config', 'force_delete_fee_deduction_config', 'force_delete_any_fee_deduction_config',
                    'replicate_fee_deduction_config', 'reorder_fee_deduction_config',
                    
                    // Language management
                    'view_language', 'view_any_language', 'create_language', 'update_language', 'delete_language', 'delete_any_language',
                    'restore_language', 'restore_any_language', 'force_delete_language', 'force_delete_any_language',
                    'replicate_language', 'reorder_language',
                    
                    // Admin user management
                    'view_admin_user', 'view_any_admin_user', 'create_admin_user', 'update_admin_user', 'delete_admin_user', 'delete_any_admin_user',
                    'restore_admin_user', 'restore_any_admin_user', 'force_delete_admin_user', 'force_delete_any_admin_user',
                    'replicate_admin_user', 'reorder_admin_user',
                    
                    // Company bank account management
                    'view_company_bank_account', 'view_any_company_bank_account', 'create_company_bank_account', 'update_company_bank_account', 'delete_company_bank_account', 'delete_any_company_bank_account',
                    'restore_company_bank_account', 'restore_any_company_bank_account', 'force_delete_company_bank_account', 'force_delete_any_company_bank_account',
                    'replicate_company_bank_account', 'reorder_company_bank_account',
                    
                    // Discount code management
                    'view_discount_code', 'view_any_discount_code', 'create_discount_code', 'update_discount_code', 'delete_discount_code', 'delete_any_discount_code',
                    'restore_discount_code', 'restore_any_discount_code', 'force_delete_discount_code', 'force_delete_any_discount_code',
                    'replicate_discount_code', 'reorder_discount_code',
                    
                    // Discount code usage management
                    'view_discount_code_usage', 'view_any_discount_code_usage', 'create_discount_code_usage', 'update_discount_code_usage', 'delete_discount_code_usage', 'delete_any_discount_code_usage',
                    'restore_discount_code_usage', 'restore_any_discount_code_usage', 'force_delete_discount_code_usage', 'force_delete_any_discount_code_usage',
                    'replicate_discount_code_usage', 'reorder_discount_code_usage',
                    
                    // Dispute message management
                    'view_dispute_message', 'view_any_dispute_message', 'create_dispute_message', 'update_dispute_message', 'delete_dispute_message', 'delete_any_dispute_message',
                    'restore_dispute_message', 'restore_any_dispute_message', 'force_delete_dispute_message', 'force_delete_any_dispute_message',
                    'replicate_dispute_message', 'reorder_dispute_message',
                    
                    // Financial settings management
                    'view_financial_settings', 'view_any_financial_settings', 'create_financial_settings', 'update_financial_settings', 'delete_financial_settings', 'delete_any_financial_settings',
                    'restore_financial_settings', 'restore_any_financial_settings', 'force_delete_financial_settings', 'force_delete_any_financial_settings',
                    'replicate_financial_settings', 'reorder_financial_settings',
                    
                    // Geo blocking setting management
                    'view_geo_blocking_setting', 'view_any_geo_blocking_setting', 'create_geo_blocking_setting', 'update_geo_blocking_setting', 'delete_geo_blocking_setting', 'delete_any_geo_blocking_setting',
                    'restore_geo_blocking_setting', 'restore_any_geo_blocking_setting', 'force_delete_geo_blocking_setting', 'force_delete_any_geo_blocking_setting',
                    'replicate_geo_blocking_setting', 'reorder_geo_blocking_setting',
                    
                    // Invitation management
                    'view_invitation', 'view_any_invitation', 'create_invitation', 'update_invitation', 'delete_invitation', 'delete_any_invitation',
                    'restore_invitation', 'restore_any_invitation', 'force_delete_invitation', 'force_delete_any_invitation',
                    'replicate_invitation', 'reorder_invitation',
                    
                    // Project setting management
                    'view_project_setting', 'view_any_project_setting', 'create_project_setting', 'update_project_setting', 'delete_project_setting', 'delete_any_project_setting',
                    'restore_project_setting', 'restore_any_project_setting', 'force_delete_project_setting', 'force_delete_any_project_setting',
                    'replicate_project_setting', 'reorder_project_setting',
                    
                    // Review subject management
                    'view_review_subject', 'view_any_review_subject', 'create_review_subject', 'update_review_subject', 'delete_review_subject', 'delete_any_review_subject',
                    'restore_review_subject', 'restore_any_review_subject', 'force_delete_review_subject', 'force_delete_any_review_subject',
                    'replicate_review_subject', 'reorder_review_subject',
                    
                    // Shipping company management
                    'view_shipping_company', 'view_any_shipping_company', 'create_shipping_company', 'update_shipping_company', 'delete_shipping_company', 'delete_any_shipping_company',
                    'restore_shipping_company', 'restore_any_shipping_company', 'force_delete_shipping_company', 'force_delete_any_shipping_company',
                    'replicate_shipping_company', 'reorder_shipping_company',
                    
                    // Transaction history management
                    'view_transaction_history', 'view_any_transaction_history', 'create_transaction_history', 'update_transaction_history', 'delete_transaction_history', 'delete_any_transaction_history',
                    'restore_transaction_history', 'restore_any_transaction_history', 'force_delete_transaction_history', 'force_delete_any_transaction_history',
                    'replicate_transaction_history', 'reorder_transaction_history',
                    
                    // Transaction invoice management
                    'view_transaction_invoice', 'view_any_transaction_invoice', 'create_transaction_invoice', 'update_transaction_invoice', 'delete_transaction_invoice', 'delete_any_transaction_invoice',
                    'restore_transaction_invoice', 'restore_any_transaction_invoice', 'force_delete_transaction_invoice', 'force_delete_any_transaction_invoice',
                    'replicate_transaction_invoice', 'reorder_transaction_invoice',
                    
                    // Translation management
                    'view_translation', 'view_any_translation', 'create_translation', 'update_translation', 'delete_translation', 'delete_any_translation',
                    'restore_translation', 'restore_any_translation', 'force_delete_translation', 'force_delete_any_translation',
                    'replicate_translation', 'reorder_translation',
                    
                    // User feedback management
                    'view_user_feedback', 'view_any_user_feedback', 'create_user_feedback', 'update_user_feedback', 'delete_user_feedback', 'delete_any_user_feedback',
                    'restore_user_feedback', 'restore_any_user_feedback', 'force_delete_user_feedback', 'force_delete_any_user_feedback',
                    'replicate_user_feedback', 'reorder_user_feedback',
                    
                    // Verification config management
                    'view_verification_config', 'view_any_verification_config', 'create_verification_config', 'update_verification_config', 'delete_verification_config', 'delete_any_verification_config',
                    'restore_verification_config', 'restore_any_verification_config', 'force_delete_verification_config', 'force_delete_any_verification_config',
                    'replicate_verification_config', 'reorder_verification_config',
                    
                    // Pages
                    'page_LogViewer',
                ],
            ],
            [
                'name' => 'admin',
                'guard_name' => 'web',
                'permissions' => [
                    // User management
                    'view_user', 'view_any_user', 'create_user', 'update_user', 'delete_user', 'delete_any_user',
                    
                    // Role management
                    'view_role', 'view_any_role', 'create_role', 'update_role', 'delete_role', 'delete_any_role',
                    
                    // Permission management
                    'view_permission', 'view_any_permission',
                    
                    // Transaction management
                    'view_transaction', 'view_any_transaction', 'update_transaction',
                    
                    // User verification
                    'view_user_verification', 'view_any_user_verification', 'update_user_verification',
                    
                    // Support ticket management
                    'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
                    
                    // Bank account management
                    'view_bank_account', 'view_any_bank_account',
                    
                    // Wallet transaction management
                    'view_wallet_transaction', 'view_any_wallet_transaction',
                    
                    // Address management
                    'view_address', 'view_any_address',
                    
                    // Notification management
                    'view_notification', 'view_any_notification', 'create_notification',
                    
                    // Country management
                    'view_country', 'view_any_country',
                    
                    // Category management
                    'view_category', 'view_any_category', 'create_category', 'update_category', 'delete_category',
                    
                    // Nationality management
                    'view_nationality', 'view_any_nationality', 'create_nationality', 'update_nationality', 'delete_nationality',
                    
                    // Dispute management
                    'view_dispute', 'view_any_dispute', 'update_dispute',
                    
                    // Wallet invoice management
                    'view_wallet_invoice', 'view_any_wallet_invoice',
                    
                    // Commission config management
                    'view_commission_config', 'view_any_commission_config',
                    
                    // Fee deduction config management
                    'view_fee_deduction_config', 'view_any_fee_deduction_config',
                    
                    // Language management
                    'view_language', 'view_any_language',
                    
                    // Admin user management
                    'view_admin_user', 'view_any_admin_user', 'create_admin_user', 'update_admin_user', 'delete_admin_user',
                ],
            ],
            [
                'name' => 'moderator',
                'guard_name' => 'web',
                'permissions' => [
                    // User management
                    'view_user', 'view_any_user', 'update_user',
                    
                    // Transaction management
                    'view_transaction', 'view_any_transaction', 'update_transaction',
                    
                    // User verification
                    'view_user_verification', 'view_any_user_verification', 'update_user_verification',
                    
                    // Support ticket management
                    'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
                    
                    // Bank account management
                    'view_bank_account', 'view_any_bank_account',
                    
                    // Wallet transaction management
                    'view_wallet_transaction', 'view_any_wallet_transaction',
                    
                    // Address management
                    'view_address', 'view_any_address',
                    
                    // Notification management
                    'view_notification', 'view_any_notification',
                    
                    // Country management
                    'view_country', 'view_any_country',
                    
                    // Category management
                    'view_category', 'view_any_category',
                    
                    // Nationality management
                    'view_nationality', 'view_any_nationality',
                    
                    // Dispute management
                    'view_dispute', 'view_any_dispute', 'update_dispute',
                    
                    // Wallet invoice management
                    'view_wallet_invoice', 'view_any_wallet_invoice',
                    
                    // Commission config management
                    'view_commission_config', 'view_any_commission_config',
                    
                    // Fee deduction config management
                    'view_fee_deduction_config', 'view_any_fee_deduction_config',
                    
                    // Language management
                    'view_language', 'view_any_language',
                    
                    // Admin user management
                    'view_admin_user', 'view_any_admin_user',
                ],
            ],
            [
                'name' => 'accountant',
                'guard_name' => 'web',
                'permissions' => [
                    // User management (read-only)
                    'view_user', 'view_any_user',
                    
                    // Transaction management (read-only)
                    'view_transaction', 'view_any_transaction',
                    
                    // Support ticket management (read-only)
                    'view_support_ticket', 'view_any_support_ticket',
                    
                    // Bank account management (read-only)
                    'view_bank_account', 'view_any_bank_account',
                    
                    // Wallet transaction management (read-only)
                    'view_wallet_transaction', 'view_any_wallet_transaction',
                    
                    // Address management (read-only)
                    'view_address', 'view_any_address',
                    
                    // Notification management (read-only)
                    'view_notification', 'view_any_notification',
                    
                    // Country management (read-only)
                    'view_country', 'view_any_country',
                    
                    // Category management (read-only)
                    'view_category', 'view_any_category',
                    
                    // Nationality management (read-only)
                    'view_nationality', 'view_any_nationality',
                    
                    // Wallet invoice management (full access)
                    'view_wallet_invoice', 'view_any_wallet_invoice', 'create_wallet_invoice', 'update_wallet_invoice', 'delete_wallet_invoice',
                    'restore_wallet_invoice', 'force_delete_wallet_invoice', 'replicate_wallet_invoice', 'reorder_wallet_invoice',
                    
                    // Commission config management (read-only)
                    'view_commission_config', 'view_any_commission_config',
                    
                    // Fee deduction config management (read-only)
                    'view_fee_deduction_config', 'view_any_fee_deduction_config',
                    
                    // Language management (read-only)
                    'view_language', 'view_any_language',
                    
                    // Admin user management (read-only)
                    'view_admin_user', 'view_any_admin_user',
                ],
            ],
            [
                'name' => 'support',
                'guard_name' => 'web',
                'permissions' => [
                    // User management (read-only)
                    'view_user', 'view_any_user',
                    
                    // Transaction management (read-only)
                    'view_transaction', 'view_any_transaction',
                    
                    // User verification (read-only)
                    'view_user_verification', 'view_any_user_verification',
                    
                    // Support ticket management (full access)
                    'view_support_ticket', 'view_any_support_ticket', 'update_support_ticket',
                    
                    // Bank account management (read-only)
                    'view_bank_account', 'view_any_bank_account',
                    
                    // Wallet transaction management (read-only)
                    'view_wallet_transaction', 'view_any_wallet_transaction',
                    
                    // Address management (read-only)
                    'view_address', 'view_any_address',
                    
                    // Notification management (read-only)
                    'view_notification', 'view_any_notification',
                    
                    // Country management (read-only)
                    'view_country', 'view_any_country',
                    
                    // Category management (read-only)
                    'view_category', 'view_any_category',
                    
                    // Nationality management (read-only)
                    'view_nationality', 'view_any_nationality',
                    
                    // Dispute management (read-only)
                    'view_dispute', 'view_any_dispute',
                    
                    // Wallet invoice management (read-only)
                    'view_wallet_invoice', 'view_any_wallet_invoice',
                    
                    // Commission config management (read-only)
                    'view_commission_config', 'view_any_commission_config',
                    
                    // Fee deduction config management (read-only)
                    'view_fee_deduction_config', 'view_any_fee_deduction_config',
                    
                    // Language management (read-only)
                    'view_language', 'view_any_language',
                    
                    // Admin user management (read-only)
                    'view_admin_user', 'view_any_admin_user',
                ],
            ],
        ];

        $this->makeRolesWithPermissions($rolesWithPermissions);
    }

    protected function createDirectPermissions(): void
    {
        $directPermissions = [
            // Permission management
            'view_permission', 'view_any_permission', 'create_permission', 'update_permission', 'delete_permission', 'delete_any_permission',
            'restore_permission', 'restore_any_permission', 'force_delete_permission', 'force_delete_any_permission',
            'replicate_permission', 'reorder_permission',
            
            // Transaction management
            'view_transaction', 'view_any_transaction', 'create_transaction', 'update_transaction', 'delete_transaction', 'delete_any_transaction',
            'restore_transaction', 'restore_any_transaction', 'force_delete_transaction', 'force_delete_any_transaction',
            'replicate_transaction', 'reorder_transaction',
            
            // User verification management
            'view_user_verification', 'view_any_user_verification', 'create_user_verification', 'update_user_verification', 'delete_user_verification', 'delete_any_user_verification',
            'restore_user_verification', 'restore_any_user_verification', 'force_delete_user_verification', 'force_delete_any_user_verification',
            'replicate_user_verification', 'reorder_user_verification',
            
            // Support ticket management
            'view_support_ticket', 'view_any_support_ticket', 'create_support_ticket', 'update_support_ticket', 'delete_support_ticket', 'delete_any_support_ticket',
            'restore_support_ticket', 'restore_any_support_ticket', 'force_delete_support_ticket', 'force_delete_any_support_ticket',
            'replicate_support_ticket', 'reorder_support_ticket',
            
            // Bank account management
            'view_bank_account', 'view_any_bank_account', 'create_bank_account', 'update_bank_account', 'delete_bank_account', 'delete_any_bank_account',
            'restore_bank_account', 'restore_any_bank_account', 'force_delete_bank_account', 'force_delete_any_bank_account',
            'replicate_bank_account', 'reorder_bank_account',
            
            // Wallet transaction management
            'view_wallet_transaction', 'view_any_wallet_transaction', 'create_wallet_transaction', 'update_wallet_transaction', 'delete_wallet_transaction', 'delete_any_wallet_transaction',
            'restore_wallet_transaction', 'restore_any_wallet_transaction', 'force_delete_wallet_transaction', 'force_delete_any_wallet_transaction',
            'replicate_wallet_transaction', 'reorder_wallet_transaction',
            
            // Address management
            'view_address', 'view_any_address', 'create_address', 'update_address', 'delete_address', 'delete_any_address',
            'restore_address', 'restore_any_address', 'force_delete_address', 'force_delete_any_address',
            'replicate_address', 'reorder_address',
            
            // Notification management
            'view_notification', 'view_any_notification', 'create_notification', 'update_notification', 'delete_notification', 'delete_any_notification',
            'restore_notification', 'restore_any_notification', 'force_delete_notification', 'force_delete_any_notification',
            'replicate_notification', 'reorder_notification',
            
            // Country management
            'view_country', 'view_any_country', 'create_country', 'update_country', 'delete_country', 'delete_any_country',
            'restore_country', 'restore_any_country', 'force_delete_country', 'force_delete_any_country',
            'replicate_country', 'reorder_country',
            
            // Category management
            'view_category', 'view_any_category', 'create_category', 'update_category', 'delete_category', 'delete_any_category',
            'restore_category', 'restore_any_category', 'force_delete_category', 'force_delete_any_category',
            'replicate_category', 'reorder_category',
            
            // Nationality management
            'view_nationality', 'view_any_nationality', 'create_nationality', 'update_nationality', 'delete_nationality', 'delete_any_nationality',
            'restore_nationality', 'restore_any_nationality', 'force_delete_nationality', 'force_delete_any_nationality',
            'replicate_nationality', 'reorder_nationality',
            
            // Dispute management
            'view_dispute', 'view_any_dispute', 'create_dispute', 'update_dispute', 'delete_dispute', 'delete_any_dispute',
            'restore_dispute', 'restore_any_dispute', 'force_delete_dispute', 'force_delete_any_dispute',
            'replicate_dispute', 'reorder_dispute',
            
            // Wallet invoice management
            'view_wallet_invoice', 'view_any_wallet_invoice', 'create_wallet_invoice', 'update_wallet_invoice', 'delete_wallet_invoice', 'delete_any_wallet_invoice',
            'restore_wallet_invoice', 'restore_any_wallet_invoice', 'force_delete_wallet_invoice', 'force_delete_any_wallet_invoice',
            'replicate_wallet_invoice', 'reorder_wallet_invoice',
            
            // Commission config management
            'view_commission_config', 'view_any_commission_config', 'create_commission_config', 'update_commission_config', 'delete_commission_config', 'delete_any_commission_config',
            'restore_commission_config', 'restore_any_commission_config', 'force_delete_commission_config', 'force_delete_any_commission_config',
            'replicate_commission_config', 'reorder_commission_config',
            
            // Fee deduction config management
            'view_fee_deduction_config', 'view_any_fee_deduction_config', 'create_fee_deduction_config', 'update_fee_deduction_config', 'delete_fee_deduction_config', 'delete_any_fee_deduction_config',
            'restore_fee_deduction_config', 'restore_any_fee_deduction_config', 'force_delete_fee_deduction_config', 'force_delete_any_fee_deduction_config',
            'replicate_fee_deduction_config', 'reorder_fee_deduction_config',
            
            // Language management
            'view_language', 'view_any_language', 'create_language', 'update_language', 'delete_language', 'delete_any_language',
            'restore_language', 'restore_any_language', 'force_delete_language', 'force_delete_any_language',
            'replicate_language', 'reorder_language',
            
            // Admin user management
            'view_admin_user', 'view_any_admin_user', 'create_admin_user', 'update_admin_user', 'delete_admin_user', 'delete_any_admin_user',
            'restore_admin_user', 'restore_any_admin_user', 'force_delete_admin_user', 'force_delete_any_admin_user',
            'replicate_admin_user', 'reorder_admin_user',
            
            // Company bank account management
            'view_company_bank_account', 'view_any_company_bank_account', 'create_company_bank_account', 'update_company_bank_account', 'delete_company_bank_account', 'delete_any_company_bank_account',
            'restore_company_bank_account', 'restore_any_company_bank_account', 'force_delete_company_bank_account', 'force_delete_any_company_bank_account',
            'replicate_company_bank_account', 'reorder_company_bank_account',
            
            // Discount code management
            'view_discount_code', 'view_any_discount_code', 'create_discount_code', 'update_discount_code', 'delete_discount_code', 'delete_any_discount_code',
            'restore_discount_code', 'restore_any_discount_code', 'force_delete_discount_code', 'force_delete_any_discount_code',
            'replicate_discount_code', 'reorder_discount_code',
            
            // Discount code usage management
            'view_discount_code_usage', 'view_any_discount_code_usage', 'create_discount_code_usage', 'update_discount_code_usage', 'delete_discount_code_usage', 'delete_any_discount_code_usage',
            'restore_discount_code_usage', 'restore_any_discount_code_usage', 'force_delete_discount_code_usage', 'force_delete_any_discount_code_usage',
            'replicate_discount_code_usage', 'reorder_discount_code_usage',
            
            // Dispute message management
            'view_dispute_message', 'view_any_dispute_message', 'create_dispute_message', 'update_dispute_message', 'delete_dispute_message', 'delete_any_dispute_message',
            'restore_dispute_message', 'restore_any_dispute_message', 'force_delete_dispute_message', 'force_delete_any_dispute_message',
            'replicate_dispute_message', 'reorder_dispute_message',
            
            // Financial settings management
            'view_financial_settings', 'view_any_financial_settings', 'create_financial_settings', 'update_financial_settings', 'delete_financial_settings', 'delete_any_financial_settings',
            'restore_financial_settings', 'restore_any_financial_settings', 'force_delete_financial_settings', 'force_delete_any_financial_settings',
            'replicate_financial_settings', 'reorder_financial_settings',
            
            // Geo blocking setting management
            'view_geo_blocking_setting', 'view_any_geo_blocking_setting', 'create_geo_blocking_setting', 'update_geo_blocking_setting', 'delete_geo_blocking_setting', 'delete_any_geo_blocking_setting',
            'restore_geo_blocking_setting', 'restore_any_geo_blocking_setting', 'force_delete_geo_blocking_setting', 'force_delete_any_geo_blocking_setting',
            'replicate_geo_blocking_setting', 'reorder_geo_blocking_setting',
            
            // Invitation management
            'view_invitation', 'view_any_invitation', 'create_invitation', 'update_invitation', 'delete_invitation', 'delete_any_invitation',
            'restore_invitation', 'restore_any_invitation', 'force_delete_invitation', 'force_delete_any_invitation',
            'replicate_invitation', 'reorder_invitation',
            
            // Project setting management
            'view_project_setting', 'view_any_project_setting', 'create_project_setting', 'update_project_setting', 'delete_project_setting', 'delete_any_project_setting',
            'restore_project_setting', 'restore_any_project_setting', 'force_delete_project_setting', 'force_delete_any_project_setting',
            'replicate_project_setting', 'reorder_project_setting',
            
            // Review subject management
            'view_review_subject', 'view_any_review_subject', 'create_review_subject', 'update_review_subject', 'delete_review_subject', 'delete_any_review_subject',
            'restore_review_subject', 'restore_any_review_subject', 'force_delete_review_subject', 'force_delete_any_review_subject',
            'replicate_review_subject', 'reorder_review_subject',
            
            // Shipping company management
            'view_shipping_company', 'view_any_shipping_company', 'create_shipping_company', 'update_shipping_company', 'delete_shipping_company', 'delete_any_shipping_company',
            'restore_shipping_company', 'restore_any_shipping_company', 'force_delete_shipping_company', 'force_delete_any_shipping_company',
            'replicate_shipping_company', 'reorder_shipping_company',
            
            // Transaction history management
            'view_transaction_history', 'view_any_transaction_history', 'create_transaction_history', 'update_transaction_history', 'delete_transaction_history', 'delete_any_transaction_history',
            'restore_transaction_history', 'restore_any_transaction_history', 'force_delete_transaction_history', 'force_delete_any_transaction_history',
            'replicate_transaction_history', 'reorder_transaction_history',
            
            // Transaction invoice management
            'view_transaction_invoice', 'view_any_transaction_invoice', 'create_transaction_invoice', 'update_transaction_invoice', 'delete_transaction_invoice', 'delete_any_transaction_invoice',
            'restore_transaction_invoice', 'restore_any_transaction_invoice', 'force_delete_transaction_invoice', 'force_delete_any_transaction_invoice',
            'replicate_transaction_invoice', 'reorder_transaction_invoice',
            
            // Translation management
            'view_translation', 'view_any_translation', 'create_translation', 'update_translation', 'delete_translation', 'delete_any_translation',
            'restore_translation', 'restore_any_translation', 'force_delete_translation', 'force_delete_any_translation',
            'replicate_translation', 'reorder_translation',
            
            // User feedback management
            'view_user_feedback', 'view_any_user_feedback', 'create_user_feedback', 'update_user_feedback', 'delete_user_feedback', 'delete_any_user_feedback',
            'restore_user_feedback', 'restore_any_user_feedback', 'force_delete_user_feedback', 'force_delete_any_user_feedback',
            'replicate_user_feedback', 'reorder_user_feedback',
            
            // Verification config management
            'view_verification_config', 'view_any_verification_config', 'create_verification_config', 'update_verification_config', 'delete_verification_config', 'delete_any_verification_config',
            'restore_verification_config', 'restore_any_verification_config', 'force_delete_verification_config', 'force_delete_any_verification_config',
            'replicate_verification_config', 'reorder_verification_config',
        ];

        $this->makeDirectPermissions($directPermissions);
    }

    protected function makeRolesWithPermissions(array $rolesWithPermissions): void
    {
        if (! blank($rolesWithPermissions)) {
            /** @var \Illuminate\Database\Eloquent\Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolesWithPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    protected function makeDirectPermissions(array $directPermissions): void
    {
        if (! blank($directPermissions)) {
            /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($directPermissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission,
                        'guard_name' => 'web',
                    ]);
                }
            }
        }
    }
}
