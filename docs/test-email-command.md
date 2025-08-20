# SafePocket Test Email Command Documentation

## Overview

The `mail:test` Artisan command allows developers and administrators to send test emails with realistic fake transaction data for testing purposes. This is essential for verifying email templates, testing email delivery systems, and ensuring proper formatting before sending emails to real users.

**✨ New Feature**: All PDF attachments now include the SafePocket logo and are optimized to fit on a single page for better user experience.

## Command Syntax

```bash
./vendor/bin/sail artisan mail:test {email} {type} [--user-id=] [--force]
```

### Arguments

- **`email`** (required): The email address to send the test email to
- **`type`** (required): The type of email to send (see supported types below)

### Options

- **`--user-id=`** (optional): Specific user ID to use for the test data
- **`--force`** (optional): Force sending even in production environment
- **`-h, --help`**: Display help information

## Supported Email Types

### 1. Transaction Related Emails

#### `seller-receipt`
Sends a payment received receipt to sellers.
- **Template**: `emails.seller-receipt`
- **Mail Class**: `SellerReceiptMail`
- **PDF**: `transaction-receipt.blade.php` with SafePocket branding
- **Data Generated**: Transaction, Product, Category, Shipping Company, Wallet Transaction, Transaction Receipt

#### `transaction-receipt`
Sends a transaction payment receipt.
- **Template**: `emails.transaction-receipt`
- **Mail Class**: `TransactionReceiptMail`
- **PDF**: `transaction-receipt.blade.php` with SafePocket branding
- **Data Generated**: Transaction, Product, Category, Shipping Company, Wallet Transaction, Transaction Receipt

#### `transaction-invoice`
Sends a transaction invoice.
- **Template**: `emails.transaction-invoice`
- **Mail Class**: `TransactionInvoiceMail`
- **PDF**: `transaction-invoice.blade.php` with SafePocket branding
- **Data Generated**: Transaction, Product, Category, Shipping Company

#### `transaction-notification`
Sends transaction notifications.
- **Template**: `emails.transaction-notification`
- **Mail Class**: `TransactionNotificationMail`
- **Data Generated**: Transaction, Product, Category, Shipping Company

#### `seller-payment-notification`
Sends payment notifications to sellers.
- **Template**: `emails.seller-payment-notification`
- **Mail Class**: `SellerPaymentNotificationMail`
- **Data Generated**: Transaction, Product, Category, Shipping Company

#### `shipping-notification`
Sends shipping notifications.
- **Template**: `emails.shipping-notification`
- **Mail Class**: `ShippingNotificationMail`
- **Data Generated**: Transaction, Product, Category, Shipping Company

### 2. Wallet & Withdrawal Emails

#### `withdrawal-request`
Sends withdrawal request confirmation.
- **Template**: `emails.withdrawal-request`
- **Mail Class**: `WithdrawalRequestMail`
- **Data Generated**: User, Wallet Transaction

#### `withdrawal-approved`
Sends withdrawal approval notification.
- **Template**: `emails.withdrawal-approved`
- **Mail Class**: `WithdrawalApprovedMail`
- **Data Generated**: User, Wallet Transaction

#### `withdrawal-rejected`
Sends withdrawal rejection notification.
- **Template**: `emails.withdrawal-rejected`
- **Mail Class**: `WithdrawalRejectedMail`
- **Data Generated**: User, Wallet Transaction

#### `wallet-invoice`
Sends wallet deposit invoice.
- **Template**: `emails.wallet-invoice`
- **Mail Class**: `WalletInvoiceMail`
- **PDF**: `wallet-invoice.blade.php` with SafePocket branding
- **Data Generated**: User, Wallet Invoice

### 3. Account & Security Emails

#### `email-verification`
Sends email verification link.
- **Template**: `emails.email-verification`
- **Mail Class**: `EmailVerificationMail`
- **Data Generated**: User, Verification URL

#### `signup-verification`
Sends account signup verification.
- **Template**: `emails.signup-verification`
- **Mail Class**: `SignUpVerification`
- **Data Generated**: User, Verification URL

#### `password-changed`
Sends password change notification.
- **Template**: `emails.password-changed`
- **Mail Class**: `PasswordChanged`
- **Data Generated**: User

#### `social-login-notification`
Sends social login notifications.
- **Template**: `emails.social-login-notification`
- **Mail Class**: `SocialLoginNotificationMail`
- **Data Generated**: User, Provider Info

#### `account-deletion-verification`
Sends account deletion verification.
- **Template**: `emails.account-deletion-verification`
- **Mail Class**: `AccountDeletionVerificationMail`
- **Data Generated**: User, Deletion Token

### 4. Support & Communication Emails

#### `support-ticket-reply`
Sends support ticket response notifications.
- **Template**: `emails.support-ticket-reply`
- **Mail Class**: `SupportTicketReplyMail`
- **Data Generated**: User, Support Ticket, Support Message

#### `contact-message`
Sends contact form message notifications.
- **Template**: `emails.contact-message`
- **Mail Class**: `ContactMessageMail`
- **Data Generated**: Contact Form Data

### 5. System Configuration Emails

#### `commission-config-change`
Sends commission rate change notifications.
- **Template**: `emails.commission-config-change`
- **Mail Class**: `CommissionConfigChangeMail`
- **Data Generated**: User, Commission Config

#### `fee-deduction-config-change`
Sends fee structure change notifications.
- **Template**: `emails.fee-deduction-config-change`
- **Mail Class**: `FeeDeductionConfigChangeMail`
- **Data Generated**: User, Fee Deduction Config

## PDF Attachments & Branding

### SafePocket Logo Integration
All PDF attachments now feature the SafePocket logo prominently displayed in the header:
- **Logo Design**: Circular gradient background with "SP" initials
- **Color Scheme**: Brand-consistent colors for each document type
- **Positioning**: Top-left corner for maximum brand visibility

### PDF Optimization Features
- **Single Page Layout**: All PDFs are optimized to fit on one A4 page
- **Compact Design**: Reduced margins (15mm) and optimized spacing
- **Efficient Layout**: Parties information arranged side-by-side to save space
- **Readable Typography**: Balanced font sizes for optimal readability

### Document Types with PDFs
1. **Transaction Invoice** (`transaction-invoice.blade.php`)
   - SafePocket logo with purple gradient
   - Client and Seller information side-by-side
   - Item breakdown and payment details
   - Bank information and important notes

2. **Transaction Receipt** (`transaction-receipt.blade.php`)
   - SafePocket logo with green gradient
   - Buyer and Seller information side-by-side
   - Product details and payment summary
   - Payment status and transaction details

3. **Wallet Invoice** (`wallet-invoice.blade.php`)
   - SafePocket logo with green gradient
   - Customer information in compact layout
   - Deposit details and payment instructions
   - Bank information and security notes

## Usage Examples

### Basic Usage

```bash
# Send a seller receipt test email
./vendor/bin/sail artisan mail:test test@example.com seller-receipt

# Send a transaction receipt test email
./vendor/bin/sail artisan mail:test test@example.com transaction-receipt

# Send an email verification test
./vendor/bin/sail artisan mail:test test@example.com email-verification
```

### Advanced Usage

```bash
# Use a specific user ID for test data
./vendor/bin/sail artisan mail:test test@example.com seller-receipt --user-id=123

# Force send in production environment (use with caution)
./vendor/bin/sail artisan mail:test test@example.com email-verification --force

# Send to your own email for testing
./vendor/bin/sail artisan mail:test your-email@gmail.com withdrawal-request
```

### Testing Multiple Email Types

```bash
# Test all major email types
./vendor/bin/sail artisan mail:test test@example.com seller-receipt
./vendor/bin/sail artisan mail:test test@example.com transaction-receipt
./vendor/bin/sail artisan mail:test test@example.com shipping-notification
./vendor/bin/sail artisan mail:test test@example.com withdrawal-request
./vendor/bin/sail artisan mail:test test@example.com email-verification
```

## How It Works

### 1. Data Generation
The command automatically generates realistic fake data using the Faker library:

- **Users**: Creates test users with realistic names, emails, and balances
- **Transactions**: Generates complete transaction records with proper relationships
- **Products**: Creates fake products with titles, descriptions, and prices
- **Categories**: Generates product categories
- **Shipping Companies**: Creates shipping company records
- **Wallet Transactions**: Generates wallet transaction records
- **Receipts**: Creates transaction receipts with metadata

### 2. Database Integrity
The command maintains proper database relationships:

- Creates products before transactions (due to foreign key constraints)
- Links transactions to products, shipping companies, and users
- Creates wallet transactions for receipt records
- Maintains referential integrity throughout the process

### 3. Cleanup Process
After sending each email, the command automatically cleans up:

- Deletes test receipts
- Deletes test wallet transactions
- Deletes test transactions
- Deletes test products
- Deletes test categories and shipping companies (if newly created)

### 4. Safety Features
Built-in safety mechanisms:

- **Production Protection**: Cannot run in production without `--force` flag
- **Email Validation**: Validates email addresses before sending
- **Error Handling**: Comprehensive error handling with detailed messages
- **Transaction Rollback**: If any step fails, the entire process is rolled back

## Data Structure

### Generated Transaction Data
```php
Transaction {
    buyer_id: User ID
    seller_id: User ID
    created_by_user_id: User ID
    product_id: Product ID
    type: 'private' | 'public'
    status: TransactionStatus::COMPLETED
    reference_code: 'TXN-{timestamp}-{random}'
    payment_completed_at: Current timestamp
    shipping_company_id: Shipping Company ID
}
```

### Generated Product Data
```php
Product {
    transaction_id: Transaction ID (updated after creation)
    category_id: Category ID
    title: Faker sentence
    condition: 'new'
    price: Random float (20-200)
    description: Faker paragraph
    is_active: true
}
```

### Generated Receipt Data
```php
TransactionReceipt {
    user_id: User ID
    transaction_id: Transaction ID
    wallet_transaction_id: Wallet Transaction ID
    amount: Random float (50-500)
    receipt_number: Generated unique number
    payment_method: 'bank_transfer' | 'credit_card'
    metadata: {
        buyer_name: Faker name
        seller_payout: {
            productPrice: Random float
            shippingCost: Random float
            shippingPaidBy: 'buyer' | 'seller'
        }
        seller_commission_deducted: Random float
    }
    generated_at: Current timestamp
}
```

## Troubleshooting

### Common Issues

#### 1. Database Constraint Errors
**Error**: `Column 'product_id' doesn't have a default value`
**Solution**: The command automatically handles this by creating products before transactions.

#### 2. Foreign Key Constraint Failures
**Error**: `Cannot delete or update a parent row: a foreign key constraint fails`
**Solution**: The command uses proper cleanup order to avoid these issues.

#### 3. Production Environment Blocking
**Error**: `This command cannot be run in production without --force flag`
**Solution**: Use `--force` flag if you're sure you want to send test emails in production.

#### 4. Invalid Email Type
**Error**: `Invalid email type. Valid types are: ...`
**Solution**: Check the list of supported email types above.

### Debug Mode

To see detailed error information, the command provides comprehensive error messages including:
- Error description
- Stack trace
- Database query details
- Line numbers in the command file

## Best Practices

### 1. Testing Strategy
- Test all email types during development
- Use realistic email addresses for testing
- Test with different user scenarios
- Verify email content and formatting
- **Check PDF attachments for proper branding and layout**

### 2. Production Usage
- Only use `--force` flag when absolutely necessary
- Test in staging environment first
- Monitor email delivery logs
- Clean up any test data that might remain

### 3. Data Management
- The command automatically cleans up test data
- No test data should remain in the database
- Monitor database size during testing
- Use specific user IDs for targeted testing

### 4. PDF Testing
- Verify SafePocket logo appears correctly
- Check that PDFs fit on single page
- Ensure parties information is properly arranged
- Test with different data scenarios

## Integration with Development Workflow

### 1. Development Phase
- Use during email template development
- Test email layouts and content
- Verify responsive design
- Check email client compatibility
- **Test PDF generation and branding**

### 2. Testing Phase
- Integrate with automated testing
- Test email delivery systems
- Verify email queue processing
- Test email attachments and PDFs
- **Validate PDF layout and content**

### 3. Deployment Phase
- Verify emails work in staging
- Test email delivery in production
- Monitor email system performance
- Validate email templates
- **Ensure PDFs render correctly in production**

## Security Considerations

### 1. Data Privacy
- Test emails contain fake data only
- No real user information is used
- Test data is automatically cleaned up
- Email addresses are validated

### 2. Production Safety
- Command is blocked in production by default
- Requires explicit `--force` flag
- Comprehensive logging of all operations
- Error handling prevents data corruption

### 3. Access Control
- Command is available to developers
- Can be restricted using Laravel's command permissions
- Logs all email sending activities
- Tracks which users run the command

## Performance Considerations

### 1. Database Operations
- Minimal database impact due to cleanup
- Efficient foreign key handling
- Optimized data generation
- Fast cleanup process

### 2. Email Delivery
- Uses Laravel's built-in mail system
- Supports queue processing
- Minimal memory footprint
- Fast execution time

### 3. Resource Usage
- Lightweight command execution
- Efficient memory management
- Minimal CPU usage
- Fast cleanup operations

### 4. PDF Generation
- Optimized PDF templates for single-page layout
- Efficient CSS styling and layout
- Minimal file size for better email delivery
- Fast PDF generation and attachment

## Future Enhancements

### 1. Planned Features
- Batch email testing
- Email template validation
- Performance benchmarking
- Integration with testing frameworks
- **PDF template customization options**

### 2. Potential Improvements
- Custom data scenarios
- Email preview functionality
- Template comparison tools
- Automated testing workflows
- **Additional PDF document types**

## Support and Maintenance

### 1. Command Updates
- Regular updates for new email types
- Bug fixes and improvements
- Performance optimizations
- Security enhancements

### 2. Documentation Updates
- Keep this documentation current
- Add new email types as they're implemented
- Update examples and use cases
- Maintain troubleshooting guides
- **Document PDF template changes**

### 3. Community Feedback
- Report issues and bugs
- Suggest new features
- Share testing strategies
- Contribute improvements

---

**Note**: This command is designed for development and testing purposes. Always use with caution in production environments and ensure proper testing procedures are followed.

**✨ PDF Features**: All PDF attachments now include SafePocket branding and are optimized for single-page layout, providing a professional and consistent user experience.
