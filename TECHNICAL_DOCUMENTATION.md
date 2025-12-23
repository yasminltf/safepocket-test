# SafePocket Platform - Technical Documentation

## Table of Contents
1. [Platform Overview](#platform-overview)
2. [Architecture](#architecture)
3. [Core Features](#core-features)
4. [Shipping & Parcel Machines](#shipping--parcel-machines)
5. [Database Schema](#database-schema)
6. [API Documentation](#api-documentation)
7. [Frontend Architecture](#frontend-architecture)
8. [Security Features](#security-features)
9. [Payment Integration](#payment-integration)
10. [Admin Panel](#admin-panel)
11. [Deployment](#deployment)
12. [Operations & Maintenance](#operations--maintenance)
13. [Development Setup](#development-setup)

## Platform Overview

**SafePocket** is a secure escrow platform for buying and selling physical goods between private users. The platform acts as a neutral intermediary, holding transaction funds in escrow and only releasing them after the buyer confirms receipt of the item.

### Core Value Proposition
- **Escrow Protection**: Funds held securely until transaction completion
- **Identity Verification**: KYC process for all users
- **Dispute Resolution**: Neutral mediation for conflicts
- **Multi-language Support**: 5 languages supported
- **Mobile-First Design**: Responsive web application
- **Parcel Machine Integration**: Support for automated parcel lockers across Baltic states
- **Discount System**: Time-based and count-based promotional codes
- **Referral Program**: User invitation and tracking system

## Architecture

### Technology Stack

#### Backend
- **Framework**: Laravel 11
- **PHP Version**: 8.2+
- **Database**: MySQL
- **Queue System**: Redis/Database
- **File Storage**: Local/S3
- **Authentication**: Session based
- **Admin Panel**: Filament PHP

#### Frontend
- **Framework**: Vue.js 3
- **Build Tool**: Vite
- **UI Framework**: Inertia.js
- **Styling**: Tailwind CSS
- **Icons**: Custom Icon System (in public/fonts/style.scss)
- **State Management**: Vue Composition API
- **Internationalization**: Vue I18n

#### Infrastructure
- **Containerization**: Docker
- **Web Server**: Nginx
- **Process Manager**: Worker
- **SSL**: Let's Encrypt
- **Monitoring**: Custom logging system
- **Live Chat Support**: Chatwoot integration (chat.safepocket.eu)

### System Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│   (Vue.js)      │◄──►│   (Laravel)     │◄──►│   (MySQL)       │
│   - Inertia.js  │    │   - API Routes  │    │   - Users       │
│   - Tailwind    │    │   - Controllers │    │   - Transactions│
│   - i18n        │    │   - Models      │    │   - Payments    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Payment       │    │   File Storage  │    │   Admin Panel   │
│   Gateway       │    │   - Images      │    │   (Filament)    │
│   - EveryPay    │    │   - Documents   │    │   - User Mgmt   │
│   - Bank Trans. │    │   - Receipts    │    │   - Transactions│
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## Core Features

### 1. User Management & Verification
- **Registration**: Email/Google OAuth
- **KYC Process**: Multi-stage identity verification
- **User Levels**: Based on verification status
- **Account Types**: Personal/Business
- **Suspension System**: Restricted access for suspended users

### 2. Transaction Management
- **Transaction Types**: Product sales, Service provision
- **Transaction Flow**: Create → Payment → Ship → Confirm → Complete
- **Public/Private Transactions**: Open marketplace vs. private deals
- **Time Management**: Configurable deadlines for each step
- **Status Tracking**: Real-time transaction status updates

### 3. Escrow System
- **Fund Holding**: Secure escrow until completion
- **Automatic Release**: Funds released on confirmation
- **Refund System**: Automatic refunds on cancellation
- **Commission Structure**: Tiered commission rates
- **Fee Management**: Platform fees and shipping costs

### 4. Payment Integration
- **EveryPay Gateway**: Credit card payments
- **Bank Transfers**: Direct bank integration
- **Invoice Payments**: B2B payment method
- **Wallet System**: Internal balance management
- **Multi-currency**: EUR primary, expansion ready

### 5. Communication System
- **In-app Chat**: Real-time messaging
- **File Sharing**: Document and image sharing
- **Notifications**: Push, email, in-app alerts
- **Support Tickets**: Customer support system

### 6. Security Features
- **Two-Factor Authentication**: SMS/Email verification + Google Authenticator (TOTP)
- **PIN Protection**: Additional security layer
- **Device Management**: Session control
- **Geo-blocking**: Location-based restrictions
- **Suspension Middleware**: Access control for suspended users
- **Admin 2FA**: Email-based two-factor authentication for admin panel

### 7. Shipping & Delivery
- **Multi-provider Support**: Omniva, Smartpost, DPD, Vennipak
- **Parcel Machines**: Automated locker delivery across Estonia, Latvia, Lithuania
- **Country-based Shipping**: Shipping companies linked to specific countries
- **Package Sizes**: Configurable package size options per shipping provider
- **Manual Shipping Cost**: Option for sellers to set custom shipping costs

### 8. Discount & Referral System
- **Discount Codes**: Time-based and count-based promotional codes
- **Commission Discounts**: Percentage discounts on platform fees
- **User Invitations**: Referral tracking and reward system
- **Code Claiming**: Users can claim and store discount codes for future use

## Transaction Logic & Rules

### Transaction Status Flow

#### Product Transactions
```
PENDING (0) → WAITING_CONFIRMATION (1) → ACCEPTED (2) → 
SHIPPED (6) → DELIVERED (7) → COMPLETED (5)
```

#### Service Transactions
```
PENDING (0) → WAITING_CONFIRMATION (1) → ACCEPTED (2) → 
IN_PROGRESS (3) → COMPLETED (4) → SUCCESSFUL (5)
```

#### Cancellation States
- **CANCELLED_BY_SELLER (11)**: Seller cancels before confirmation
- **CANCELLED_BY_BUYER (12)**: Buyer cancels before confirmation
- **CANCELLED_BY_ADMIN (13)**: Admin intervention
- **CANCELLED_BY_SYSTEM (14)**: System timeout/error
- **REJECTED (3)**: One party rejects the transaction
- **EXPIRED (8)**: Transaction expires due to time limits

#### Dispute States
- **DISPUTE (9)**: Transaction under dispute resolution
- **REPORTED (15)**: Transaction reported for review
- **REFUNDED (10)**: Funds refunded to buyer

### Transaction Creation Rules

#### User Eligibility
- **KYC Required**: All users must complete identity verification
- **Transaction Limits**: Users have maximum open transaction limits based on verification level
- **Amount Limits**: Maximum transaction amounts based on user level
- **Suspension Check**: Suspended users cannot create transactions

#### Validation Rules

##### Product Transactions
```php
// Required fields
'product.transactionType' => 'required|in:product,service'
'product.categoryId' => 'required|exists:categories,id'
'product.title' => 'required|string|max:255'
'product.price' => 'required|numeric|min:0.01'
'product.condition' => 'required|in:new,used'
'parties.role' => 'required|in:buyer,seller'
'parties.isPublic' => 'required|boolean'
'delivery.paymentDeadline' => 'required|string'
'delivery.shipping.provider.id' => 'required|exists:shipping_companies,id'
'delivery.shipping.payer' => 'required|in:buyer,seller'
'delivery.shipping.timeToPost' => 'required|string'

// Conditional fields
'delivery.timeToConfirm' => 'required_if:parties.isPublic,false'
'delivery.timeToJoin' => 'required_if:parties.isPublic,true'
'delivery.address' => 'required_if:parties.isPublic,false|required_if:parties.role,buyer'
```

##### Service Transactions
```php
'service.startDate' => 'required|date|after_or_equal:today'
'service.deadline' => 'required|date|after:service.startDate'
'service.description' => 'required|string|min:10'
```

#### Business Logic Rules

##### Public vs Private Transactions
- **Public Transactions**: Open marketplace, anyone can join
- **Private Transactions**: Invitation-only, specific buyer/seller
- **Time Management**: Different time limits for public (timeToJoin) vs private (timeToConfirm)
- **Address Requirements**: Public transactions by sellers don't require immediate address

##### Payment Rules
- **Escrow Required**: All funds held in escrow until completion
- **Commission Calculation**: Tiered commission based on transaction amount
- **Payment Deadlines**: Configurable payment time limits
- **Refund Policy**: Automatic refunds on cancellation before shipping

##### Shipping Rules
- **Provider Selection**: Required shipping company selection
- **Package Size**: Optional package size selection
- **Cost Allocation**: Buyer or seller can pay shipping costs
- **Tracking**: Required tracking number for shipped items
- **Parcel Machine Delivery**: Optional delivery to parcel machine locker
- **Country-based Providers**: Shipping companies filtered by buyer's country
- **Manual Shipping Cost**: Sellers can specify custom shipping costs when required

### Transaction Identifiers

Each transaction has two identifiers:
- **reference_code**: Full alphanumeric reference (e.g., `TRX-ABC123DEF456`)
- **short_code**: 6-character Base62 code for easy sharing (e.g., `Ab3Xy9`)

The short_code is automatically generated on transaction creation using a unique Base62 algorithm.

### Transaction Controller Methods

#### Core Methods
- **`store()`**: Create new transaction with validation
- **`show()`**: Display transaction details
- **`update()`**: Update transaction information
- **`confirm()`**: Confirm transaction by both parties
- **`ship()`**: Mark product as shipped
- **`confirmDelivery()`**: Confirm product delivery
- **`cancel()`**: Cancel transaction
- **`report()`**: Report transaction for review

#### Payment Methods
- **`payment()`**: Display payment options
- **`processPayment()`**: Process payment via EveryPay
- **`createPaymentInvoice()`**: Generate payment invoice
- **`paymentSuccess()`**: Handle successful payment

#### Service Methods
- **`markServiceCompleted()`**: Mark service as completed
- **`confirmServiceDelivery()`**: Confirm service delivery

### Chat System Logic

#### ChatController Features
- **`apiIndex()`**: List user's chat conversations
- **`show()`**: Display chat interface for transaction
- **`sendMessage()`**: Send text messages
- **`sendFiles()`**: Send file attachments
- **`getMessages()`**: Retrieve chat history

#### Chat Rules
- **Transaction-based**: Each chat tied to specific transaction
- **File Sharing**: Support for images and documents
- **Message Truncation**: Long messages truncated in lists
- **Notification System**: Real-time message notifications
- **File Management**: Secure file storage and retrieval

### Dispute System Logic

#### DisputeController Features
- **`open()`**: Open dispute for transaction
- **`cancel()`**: Cancel open dispute
- **`sendMessage()`**: Send dispute messages
- **`sendFiles()`**: Send dispute evidence files
- **`getMessages()`**: Retrieve dispute conversation

#### Dispute Rules
- **Eligibility**: Can only open dispute for active transactions
- **Evidence Required**: Must provide evidence for dispute
- **Admin Review**: All disputes reviewed by admin
- **Resolution Process**: Structured dispute resolution workflow
- **Message Templates**: Pre-defined dispute message templates

### Time Management System

#### Time Conversion Logic
```php
// Convert time strings to hours
private function convertTimeToHours($timeString)
{
    // Format: "7d" = 7 days, "24h" = 24 hours
    $match = preg_match('/^(\d+)([hd])$/', $timeString, $matches);
    if ($match) {
        $value = (int) $matches[1];
        $unit = $matches[2];
        return $unit === 'h' ? $value : $value * 24;
    }
    return 24; // Default to 24 hours
}
```

#### Deadline Management
- **Confirmation Deadlines**: Time for parties to confirm transaction
- **Payment Deadlines**: Time to complete payment
- **Shipping Deadlines**: Time to ship product
- **Service Deadlines**: Time to complete service
- **Automatic Expiration**: Transactions expire if deadlines not met

### Commission & Fee Structure

#### Commission Tiers
```php
// Based on transaction amount
Tier 1: 0 - €100 (e.g., 3.5%)
Tier 2: €100 - €500 (e.g., 3.0%)
Tier 3: €500 - €1000 (e.g., 2.5%)
Tier 4: €1000+ (e.g., 2.0%)
```

#### Fee Types
- **Platform Commission**: Percentage of transaction value
- **Shipping Costs**: Actual shipping provider costs
- **Payment Processing**: EveryPay processing fees
- **Minimum Commission**: Minimum fee regardless of amount

#### Financial Settings (Configurable Fees)

Payment method fees are configured via `FinancialSettings`:

| Setting | Description |
|---------|-------------|
| online_banking_fee_before | Fixed fee before percentage |
| online_banking_fee_after | Percentage fee after fixed |
| card_fee_before | Card payment fixed fee |
| card_fee_after | Card payment percentage |
| invoice_fee_before | Invoice fixed fee |
| invoice_fee_after | Invoice percentage |
| withdraw_fee_before | Withdrawal fixed fee |
| withdraw_fee_after | Withdrawal percentage |

Fees are applied as: `total = amount + fee_before + (amount * fee_after / 100)`

### Notification System

#### Transaction Notifications
- **Status Changes**: Real-time status update notifications
- **Payment Alerts**: Payment received/processed notifications
- **Deadline Warnings**: Approaching deadline alerts
- **Dispute Alerts**: Dispute opened/resolved notifications
- **Chat Messages**: New message notifications

#### Notification Channels
- **In-app**: Real-time in-application notifications
- **Email**: Email notifications for important events
- **Push**: Mobile push notifications (if PWA enabled)
- **SMS**: Critical alerts via SMS (if configured)

#### NotificationService Trait

The `NotificationService` trait provides a centralized system for creating localized notifications. It's used by controllers and services to generate notifications based on user language preferences.

##### Architecture Overview

```php
// Location: app/Traits/NotificationService.php
trait NotificationService
{
    // Translation helper method
    protected function getNotificationTranslation(User $user, string $key, array $replacements = []): string
    
    // Notification creation methods
    public function createTransactionInvoiceApprovedNotificationForBuyer(Transaction $transaction, $amount): Notification
    public function createTransactionInvoiceApprovedNotificationForSeller(Transaction $transaction, $amount): Notification
    public function createTransactionInvoiceRefundNotification(User $buyer, Transaction $transaction, $refundAmount): Notification
    // ... 20+ more notification methods
}
```

##### Translation System

The notification system uses a multi-layered translation approach:

1. **User Language Detection**: Gets user's preferred language from `$user->language` (defaults to 'en')
2. **Translation Retrieval**: Uses `Translation` model to fetch translations from database
3. **Fallback System**: Falls back to English if translation not found
4. **Placeholder Replacement**: Replaces dynamic content with actual values

```php
protected function getNotificationTranslation(User $user, string $key, array $replacements = []): string
{
    $locale = $user->language ?? 'en';
    $translation = Translation::get($locale, "notifications.{$key}");
    
    if (!$translation) {
        // Fallback to English if translation not found
        $translation = Translation::get('en', "notifications.{$key}");
    }
    
    if (!$translation) {
        // Final fallback to key itself
        return $key;
    }
    
    // Replace placeholders
    foreach ($replacements as $placeholder => $value) {
        $translation = str_replace("{{$placeholder}}", $value, $translation);
    }
    
    return $translation;
}
```

##### Available Notification Types

The system supports 24 different notification types across multiple categories:

**Payment Notifications:**
- `paymentApproved` - Invoice payment approved
- `paymentReceived` - Payment received confirmation
- `transactionInvoiceRefunded` - Transaction refunded via invoice
- `walletPayment` - Wallet payment processed
- `walletCredited` - Wallet credited with funds
- `walletCreditAmount` - Specific amount credited

**Transaction Lifecycle:**
- `newTransactionRequest` - New transaction created
- `transactionConfirmed` - Transaction confirmed by party
- `invoiceIssued` - Payment invoice issued
- `itemShipped` - Product shipped notification
- `deliveryConfirmed` - Delivery confirmed by buyer
- `successfulTransaction` - Transaction completed successfully

**Request Notifications:**
- `buyRequest` - Buy request sent
- `sellRequest` - Sell request sent
- `publicTransactionJoin` - Someone joined public transaction

**Review Notifications:**
- `leaveReview` - Review request for completed transaction
- `reviewRequest` - Generic review request

**Service Notifications:**
- `serviceCompleted` - Service marked as completed
- `serviceDeliveryConfirmed` - Service delivery confirmed
- `newServiceRequest` - New service request
- `servicePaymentProcessed` - Service payment processed
- `servicePaymentReceived` - Service payment received

**Communication:**
- `chatMessage` - New chat message received

##### Translation Keys Structure

All notification translations are stored under the `notifications` key in language files:

```javascript
// resources/js/lang/en.js
notifications: {
    paymentApproved: {
        title: "Payment Approved",
        message: "Your invoice for transaction #{referenceCode} has been approved."
    },
    transactionConfirmed: {
        title: "Transaction Confirmed",
        messageBuyer: "{confirmerName} has confirmed the transaction. Please make the payment to proceed.",
        messageSeller: "{confirmerName} has confirmed the transaction. Transaction is now active."
    },
    walletCredited: {
        title: "Wallet Credited",
        messageWithShippingAndFee: "€{creditedAmount} has been credited to your wallet for completed transaction #{referenceCode} (€{productPrice} product + €{shippingCost} shipping - €{sellerCommission} platform fee).",
        messageWithShipping: "€{creditedAmount} has been credited to your wallet for completed transaction #{referenceCode} (€{productPrice} product + €{shippingCost} shipping).",
        messageWithFee: "€{creditedAmount} has been credited to your wallet for completed transaction #{referenceCode} (€{productPrice} product - €{sellerCommission} platform fee).",
        message: "€{creditedAmount} has been credited to your wallet for completed transaction #{referenceCode}."
    }
    // ... more notification types
}
```

##### Supported Languages

The notification system supports 5 languages:
- **English (en)** - Default fallback language
- **Estonian (et)** - Eesti keel
- **Russian (ru)** - Русский язык
- **Latvian (lv)** - Latviešu valoda
- **Lithuanian (lt)** - Lietuvių kalba

##### Placeholder System

Notifications support dynamic content through placeholders:

**Common Placeholders:**
- `{referenceCode}` - Transaction reference code
- `{creatorName}` - Name of transaction creator
- `{buyerName}` - Buyer's name
- `{sellerName}` - Seller's name
- `{productName}` - Product name
- `{productTitle}` - Product title
- `{totalAmount}` - Formatted amount
- `{deadlineText}` - Human-readable deadline

**Service-specific Placeholders:**
- `{serviceProviderName}` - Service provider's name
- `{clientName}` - Client's name
- `{serviceTitle}` - Service title
- `{joinerName}` - Name of person who joined transaction
- `{joinerRole}` - Role of person who joined (buyer/seller)

**Financial Placeholders:**
- `{creditedAmount}` - Amount credited to wallet
- `{productPrice}` - Product price
- `{shippingCost}` - Shipping cost
- `{sellerCommission}` - Platform commission
- `{formattedAmount}` - Formatted monetary amount

##### Conditional Messages

Some notifications use conditional logic to select appropriate messages:

```php
// Example: Different messages for products vs services
$messageKey = $transaction->isServiceTransaction() ? 'walletPayment.messageService' : 'walletPayment.messageProduct';
$message = $this->getNotificationTranslation($buyer, $messageKey, [
    'totalAmount' => $totalAmount,
    'referenceCode' => $transaction->reference_code
]);

// Example: Different messages based on user role
if ($creatorRole === 'buyer') {
    $messageKey = 'transactionConfirmed.messageBuyer';
} else {
    $messageKey = 'transactionConfirmed.messageSeller';
}
```

##### Usage Examples

**Basic Notification Creation:**
```php
// In a controller or service
use App\Traits\NotificationService;

class TransactionController extends Controller
{
    use NotificationService;
    
    public function confirmTransaction(Transaction $transaction)
    {
        // Create notification for the other party
        $this->createTransactionConfirmationNotification(
            $transaction->creator, 
            $transaction
        );
    }
}
```

**Notification with Custom Data:**
```php
// Create wallet credit notification with specific amount
$this->createWalletCreditAmountNotification(
    $seller, 
    $transaction, 
    $creditedAmount
);
```

**Service-specific Notifications:**
```php
// Create service completion notification
$this->createServiceCompletedNotification(
    $client, 
    $transaction
);
```

##### Adding New Notifications

To add a new notification type, follow these steps:

**1. Add Translation Keys to Language Files**

Add the new notification keys to all 5 language files:

```javascript
// resources/js/lang/en.js
notifications: {
    // ... existing notifications
    newNotificationType: {
        title: "New Notification Title",
        message: "Your notification message with {placeholder}."
    }
}
```

**2. Import Translations to Database**

Run the translation import command:
```bash
php artisan translations:import
```

**3. Add Notification Method to NotificationService**

```php
// In app/Traits/NotificationService.php
public function createNewNotificationTypeNotification(User $user, Transaction $transaction, $customData = null): Notification
{
    return $this->createNotification($user, [
        'type' => Notification::TYPE_CUSTOM, // or appropriate type
        'title' => $this->getNotificationTranslation($user, 'newNotificationType.title'),
        'message' => $this->getNotificationTranslation($user, 'newNotificationType.message', [
            'placeholder' => $customData
        ]),
        'icon' => 'appropriate-icon',
        'target_link' => route('appropriate.route', ['param' => $value]),
        'metadata' => [
            'transaction_id' => $transaction->id,
            'custom_data' => $customData
        ]
    ]);
}
```

**4. Use the New Notification**

```php
// In your controller or service
$this->createNewNotificationTypeNotification($user, $transaction, $customData);
```

##### Notification Types Constants

The system uses predefined notification types defined in the `Notification` model:

```php
// Common notification types
const TYPE_PAYMENT_SUCCESS = 'payment_success';
const TYPE_TRANSACTION_REQUEST = 'transaction_request';
const TYPE_TRANSACTION_SUCCESS = 'transaction_success';
const TYPE_TRANSACTION_REFUND = 'transaction_refund';
const TYPE_WALLET_CREDIT = 'wallet_credit';
const TYPE_REVIEW_REQUEST = 'review_request';
const TYPE_CHAT_MESSAGE = 'chat_message';
const TYPE_BUY_REQUEST = 'buy_request';
```

##### Best Practices

**1. Always Use Translations**
```php
// ✅ Good - Uses translation system
'title' => $this->getNotificationTranslation($user, 'notificationType.title'),
'message' => $this->getNotificationTranslation($user, 'notificationType.message', $replacements),

// ❌ Bad - Hardcoded text
'title' => 'Payment Received',
'message' => 'Your payment has been processed.',
```

**2. Provide Meaningful Placeholders**
```php
// ✅ Good - Clear placeholder names
$this->getNotificationTranslation($user, 'message', [
    'buyerName' => $buyer->name,
    'totalAmount' => number_format($amount, 2),
    'referenceCode' => $transaction->reference_code
]);

// ❌ Bad - Unclear placeholder names
$this->getNotificationTranslation($user, 'message', [
    'name' => $buyer->name,
    'amount' => $amount,
    'ref' => $transaction->reference_code
]);
```

**3. Handle Conditional Messages**
```php
// ✅ Good - Conditional message selection
$messageKey = $transaction->isServiceTransaction() ? 'messageService' : 'messageProduct';
$message = $this->getNotificationTranslation($user, $messageKey, $replacements);

// ❌ Bad - Single message for all cases
$message = $this->getNotificationTranslation($user, 'message', $replacements);
```

**4. Include Relevant Metadata**
```php
// ✅ Good - Comprehensive metadata
'metadata' => [
    'transaction_id' => $transaction->id,
    'transaction_reference' => $transaction->reference_code,
    'buyer_name' => $buyer->name,
    'buyer_id' => $buyer->id,
    'amount' => $amount,
    'payment_method' => 'wallet'
]
```

##### Testing Notifications

**1. Test Translation Keys**
```bash
# Import translations after adding new keys
php artisan translations:import

# Clear cache to ensure new translations are loaded
php artisan cache:clear
```

**2. Test Notification Creation**
```php
// In a test or tinker
$user = User::find(1);
$transaction = Transaction::find(1);

// Test the notification method
$notification = $this->createNewNotificationTypeNotification($user, $transaction, 'test data');

// Verify notification was created
assert($notification instanceof Notification);
assert($notification->title !== null);
assert($notification->message !== null);
```

**3. Test Different Languages**
```php
// Test with different user languages
$user->language = 'et'; // Estonian
$notification = $this->createNewNotificationTypeNotification($user, $transaction);

$user->language = 'ru'; // Russian  
$notification = $this->createNewNotificationTypeNotification($user, $transaction);
```

##### Troubleshooting

**Common Issues:**

1. **Translation Not Found**
   - Ensure translation key exists in all language files
   - Run `php artisan translations:import`
   - Check for typos in translation keys

2. **Placeholder Not Replaced**
   - Verify placeholder names match exactly
   - Check that replacement values are not null
   - Ensure placeholder format is `{placeholderName}`

3. **Fallback to English**
   - Check if translation exists in target language
   - Verify user's language preference is set correctly
   - Ensure Translation model is working properly

4. **Notification Not Created**
   - Check if Notification model is imported
   - Verify all required fields are provided
   - Check database connection and permissions

##### Performance Considerations

- **Caching**: Translations are cached for 7 days for performance
- **Batch Operations**: Create multiple notifications in batches when possible
- **Database Queries**: Use eager loading for related models
- **Memory Usage**: Clear large arrays after notification creation

##### Integration with Other Systems

**Email Notifications:**
```php
// Notifications can trigger email notifications
Mail::to($user->email)->send(new TransactionNotificationMail($notification));
```

**Push Notifications:**
```php
// Notifications can trigger push notifications
$this->sendPushNotification($user, $notification);
```

**Activity Logging:**
```php
// Log notification creation for audit trail
Log::info('Notification created', [
    'user_id' => $user->id,
    'notification_type' => $notification->type,
    'transaction_id' => $transaction->id
]);
```

## Shipping & Parcel Machines

### Overview

The shipping system supports multiple shipping providers across Baltic states (Estonia, Latvia, Lithuania) with parcel machine (locker) delivery options.

### Supported Shipping Providers

| Provider | Countries | Parcel Machines | Address Delivery |
|----------|-----------|-----------------|------------------|
| Omniva | EE, LV, LT | ✓ | ✓ |
| Smartpost | EE, LV | ✓ | ✓ |
| DPD | EE, LV, LT | ✓ | ✓ |
| Vennipak | EE, LV, LT | ✓ | ✓ |

### Parcel Machine System

#### Data Structure

Parcel machines are stored with the following attributes:
- **shipping_company_id**: Link to shipping provider
- **country_id**: Country where the machine is located
- **name**: Machine identifier/name
- **address**: Physical address
- **city**: City location
- **zip**: Postal code
- **x_coordinate/y_coordinate**: GPS coordinates for mapping

#### API Endpoints

```php
// Get parcel machines for a shipping company in a specific country
GET /api/shipping/parcel-machines?shipping_company_id=1&country_id=1&search=Tallinn

// Response includes:
// - parcel_machines: Full list of machines
// - grouped_by_city: Machines grouped by city for easier navigation
// - cities: List of unique cities
```

#### Frontend Integration

The `ParcelMachineSelectionPopup.vue` component provides:
- Country selection
- Shipping company selection
- City filtering
- Search functionality
- Machine selection with full address display

#### Shipping Flow with Parcel Machines

1. **Seller selects shipping provider** → Filtered by buyer's country
2. **Seller chooses delivery method** → Address or Parcel Machine
3. **If Parcel Machine selected** → Buyer selects specific machine
4. **Package size selection** → Based on shipping provider options
5. **Shipping cost determination** → From package size or manual entry

### Country-Shipping Company Relationship

Shipping companies are linked to countries through a pivot table (`country_shipping_company`), allowing:
- Different providers per country
- Easy expansion to new markets
- Country-specific pricing

### Package Sizes

Each shipping company can have multiple package size options:

```php
ShippingPackageSize:
- id, shipping_company_id, name
- dimensions, price, is_active, sort_order
```

### Shipping Configuration Options

Shipping companies have configurable flags:
- **requires_address**: Whether address delivery is available
- **shipping_fee_required**: Whether shipping cost must be specified
- **delivery_time_required**: Whether delivery time must be specified

### Seeders Available

```bash
# Import parcel machines for all providers
php artisan db:seed --class=ParcelMachineSeeder

# Provider-specific seeders
php artisan db:seed --class=SmartpostEstoniaParcelMachineSeeder
php artisan db:seed --class=SmartpostLatviaParcelMachineSeeder
php artisan db:seed --class=DpdParcelMachineSeeder
php artisan db:seed --class=DpdLatviaParcelMachineSeeder
php artisan db:seed --class=DpdLithuaniaParcelMachineSeeder
php artisan db:seed --class=VennipakParcelMachineSeeder
```

## Database Schema

### Core Models

#### User Model
```php
- id, name, username, email, password
- first_name, middle_name, last_name
- date_of_birth, gender, nationality_id
- user_level, user_type (personal/business)
- company_name, registration_number, vat_number
- legal_address, operational_address
- country_of_incorporation, official_email
- contact_phone, website_url, company_logo
- two_factor_enabled, pin, pin_enabled
- balance, email_verified_at, status
- is_admin, suspended_at, suspension_reason
- terms_accepted_at, terms_version
- is_trusted_merchant, success_rate
- total_transactions, successful_transactions
- monthly_limit, trusted_merchant_approved_at
- discount_percent, deletion_requested_at
- completed_tours, locale
```

#### Transaction Model
```php
- id, buyer_id, seller_id, created_by_user_id
- product_id, type, transaction_type
- status, delivery_address, shipping_company_id
- shipping_package_size_id, shipping_cost_on
- shipping_time, offer_deadline, tracking_number
- buyer_confirmed_at, seller_confirmed_at
- confirmation_deadline, payment_deadline
- payment_completed_at, reference_code, short_code
- buyer_discount_percent, seller_discount_percent
- service_start_date, service_deadline, service_details
- parcel_machine_id, manual_shipping_cost, buyer_country_id
- service_executed_at, service_confirmed_at
```

#### ParcelMachine Model
```php
- id, shipping_company_id, country_id
- name, address, city, zip
- x_coordinate, y_coordinate
- is_active, created_at, updated_at
```

#### ShippingCompany Model
```php
- id, name, slug, image, price
- phone, email, website, description
- is_active, requires_address
- shipping_fee_required, delivery_time_required
- sort_order, created_at, updated_at
```

#### DiscountCode Model
```php
- id, code, name, description
- type (time_based, count_based)
- discount_percentage, status
- valid_from, valid_until
- max_usage_count, current_usage_count
- claimed_by (JSON array of user IDs)
```

#### Invitation Model
```php
- id, inviter_user_id, email, token
- sent_at, accepted_at, accepted_user_id
- expires_at, created_at, updated_at
```

#### FinancialSettings Model
```php
- id, online_banking_fee_before, online_banking_fee_after
- card_fee_before, card_fee_after
- invoice_fee_before, invoice_fee_after
- withdraw_fee_before, withdraw_fee_after
- is_active, created_at, updated_at
```

#### KycSentence Model
```php
- id, sentence, is_active, sort_order
- created_at, updated_at
```

#### Product Model
```php
- id, name, description, price, condition
- category_id, transaction_type, product_link
- seller_id, is_active, created_at, updated_at
```

#### WalletTransaction Model
```php
- id, user_id, type, amount, balance_before
- balance_after, status, description, reference_id
- related_transaction_id, metadata, processed_at
```

### Key Relationships
- User hasMany Transactions (as buyer/seller)
- Transaction belongsTo Product
- Transaction belongsTo ShippingCompany
- Transaction belongsTo ParcelMachine
- Transaction belongsTo Country (buyer_country)
- User hasMany WalletTransactions
- User hasOne UserVerification
- Transaction hasMany ChatMessages
- ShippingCompany hasMany ParcelMachines
- ShippingCompany belongsToMany Countries
- Country belongsToMany ShippingCompanies
- ParcelMachine belongsTo ShippingCompany
- ParcelMachine belongsTo Country
- DiscountCode hasMany DiscountCodeUsages
- User hasMany Invitations (as inviter)
- KycSentence hasMany KycSentenceTranslations

## API Documentation

### Authentication
All API endpoints require authentication via Laravel Sanctum.

### Core Endpoints

#### Transactions
```
GET    /api/transactions              # List user transactions
GET    /api/transactions/{id}         # Get transaction details
POST   /api/transactions              # Create new transaction
POST   /api/transactions/{id}/ship    # Mark as shipped
GET    /api/transactions/{id}/history # Transaction history
```

#### Categories
```
GET    /api/categories                # Get categories (localized)
```

#### Chat
```
GET    /api/chats                     # List user chats
GET    /api/chat/{transactionId}/messages # Get chat messages
```

#### Support
```
GET    /api/support/{ticket}/messages # Get support messages
```

#### Notifications
```
GET    /api/notifications/unread-count # Get unread count
POST   /api/notifications/mark-read   # Mark as read
POST   /api/notifications/mark-all-read # Mark all as read
```

#### Wallet
```
GET    /api/withdrawal-requirements   # Get withdrawal requirements
```

#### Shipping
```
GET    /api/shipping/countries                # Get countries with shipping companies
GET    /api/shipping/countries/active         # Get active countries for dropdowns
GET    /api/shipping/companies-by-country     # Get shipping companies by country
GET    /api/shipping/parcel-machines          # Get parcel machines (filtered)
GET    /api/shipping/package-sizes            # Get package sizes for shipping company
```

#### User
```
GET    /api/user/tour-status/{tourName}       # Get tour completion status
POST   /api/user/tour-completed               # Mark tour as completed
POST   /api/user/tour-reset                   # Reset specific tour
POST   /api/user/tours-reset-all              # Reset all tours
GET    /api/user/completed-tours              # Get all completed tours
GET    /api/user/transaction-limits           # Get user's transaction limits
```

#### Verification
```
GET    /api/verification-configs/{level}      # Get verification config by level
GET    /api/financial-settings                # Get active financial settings
```

#### KYC
```
GET    /api/kyc-sentences                     # Get KYC verification sentences
```

### Response Format
```json
{
  "success": true,
  "data": {},
  "message": "Success message"
}
```

## Frontend Architecture

### Technology Stack
- **Vue.js 3**: Composition API with `<script setup>` syntax
- **Inertia.js**: Server-side rendering with SPA-like experience
- **Vite**: Fast build tool and development server
- **Tailwind CSS**: Utility-first CSS framework
- **Vue I18n**: Internationalization and localization
- **Axios**: HTTP client for API requests
- **Ziggy**: Laravel route helper for frontend

### Server-Side Rendering (SSR)

The platform uses Inertia.js SSR for improved SEO and initial page load performance on specific pages (e.g., landing pages).

#### SSR Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Browser       │    │   Laravel App   │    │   SSR Server    │
│   Request       │───►│   (PHP-FPM)     │───►│   (Node.js)     │
│                 │    │                 │    │   Port 13714    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         ▲                      │                      │
         │                      │                      │
         └──────────────────────┴──────────────────────┘
                    Pre-rendered HTML Response
```

#### SSR Configuration Files

| File | Purpose |
|------|---------|
| `resources/js/ssr.js` | SSR entry point - defines which pages are SSR-enabled |
| `config/inertia.php` | Inertia SSR configuration (enabled, URL, bundle path) |
| `bootstrap/ssr/ssr.js` | Compiled SSR bundle (generated by `npm run build`) |
| `vite.config.js` | Vite SSR build configuration |

#### SSR-Enabled Pages

Currently, SSR is enabled only for the landing page (`Landing2.vue`) to optimize SEO. Other pages render client-side for better interactivity.

```javascript
// resources/js/ssr.js
const pages = {
    'landing2': LandingPage,
    'Landing2': LandingPage
}
```

#### Environment Variables

```env
# Enable/disable SSR
INERTIA_SSR_ENABLED=true

# SSR server URL
# Local development: http://127.0.0.1:13714
# Docker production: http://ssr:13714 (uses Docker service name)
INERTIA_SSR_URL=http://127.0.0.1:13714
```

### Component Structure
```
resources/js/
├── Components/                    # Reusable components
│   ├── Modals/                   # Modal components
│   │   ├── BaseModal.vue         # Base modal wrapper
│   │   ├── MenuModal.vue         # Mobile navigation menu
│   │   ├── SignOutConfirmModal.vue
│   │   └── CategoryModal.vue     # Category selection modal
│   ├── Popups/                   # Popup components
│   │   ├── Transaction/          # Transaction-related popups
│   │   │   ├── TimeToJoinPopup.vue
│   │   │   ├── TimeToConfirmPopup.vue
│   │   │   ├── ShippingPopup.vue          # Shipping provider selection
│   │   │   ├── ParcelMachineSelectionPopup.vue  # Parcel machine picker
│   │   │   └── DeliveryAddressPopup.vue   # Delivery address management
│   │   └── Wallet/               # Wallet-related popups
│   ├── Forms/                    # Form components
│   │   ├── InputField.vue
│   │   ├── SelectField.vue
│   │   └── FileUpload.vue
│   ├── Layouts/                  # Layout components
│   │   ├── AppLayout.vue         # Main app layout
│   │   ├── ProfileLayout.vue     # Profile section layout
│   │   └── PublicLayout.vue      # Public pages layout
│   ├── Icon.vue                  # Custom icon component
│   └── ToastContainer.vue        # Toast notifications
├── Pages/                        # Page components
│   ├── Dashboard.vue             # Main dashboard
│   ├── Welcome.vue               # Landing page
│   ├── Landing.vue               # Marketing landing page
│   ├── Landing2.vue              # Alternative landing page
│   ├── Transaction/              # Transaction pages
│   │   ├── Index.vue             # Transaction list
│   │   ├── Create.vue            # Transaction creation
│   │   ├── Show.vue              # Transaction details
│   │   └── Edit.vue              # Transaction editing
│   ├── Wallet/                   # Wallet pages
│   │   ├── Index.vue             # Wallet overview
│   │   ├── Deposit.vue           # Deposit funds
│   │   └── Withdraw.vue          # Withdraw funds
│   ├── Profile/                  # Profile pages
│   │   ├── Index.vue             # Profile overview
│   │   ├── Settings.vue          # Profile settings
│   │   ├── Security.vue          # Security settings
│   │   └── Devices.vue           # Device management
│   ├── Chat/                     # Chat pages
│   │   ├── Index.vue             # Chat list
│   │   └── Show.vue              # Chat conversation
│   ├── Support/                  # Support pages
│   │   ├── Index.vue             # Support tickets
│   │   ├── Create.vue            # Create ticket
│   │   └── Show.vue              # Ticket details
│   ├── Auth/                     # Authentication pages
│   │   ├── Login.vue             # Login page
│   │   ├── Register.vue          # Registration page
│   │   └── ForgotPassword.vue    # Password reset
│   └── Terms/                    # Terms and conditions
│       └── Accept.vue            # Terms acceptance
├── Layouts/                      # Layout templates
│   ├── AppLayout.vue             # Main application layout
│   ├── ProfileLayout.vue         # Profile section layout
│   └── PublicLayout.vue          # Public pages layout
├── Services/                     # Business logic services
│   ├── ToastService.js           # Toast notification service
│   ├── ApiService.js             # API communication service
│   └── AuthService.js            # Authentication service
├── Composables/                  # Vue composables
│   ├── useCsrfToken.js           # CSRF token management
│   ├── usePolling.js             # Real-time polling
│   └── useNotifications.js       # Notification handling
├── lang/                         # Translation files
│   ├── en.js                     # English translations
│   ├── et.js                     # Estonian translations
│   ├── ru.js                     # Russian translations
│   ├── lv.js                     # Latvian translations
│   └── lt.js                     # Lithuanian translations
└── app.js                        # Application entry point
```

### Key Components Deep Dive

#### Transaction Creation (Create.vue)
- **Multi-step Form**: 4-step transaction creation process
- **Dynamic Validation**: Real-time form validation
- **File Upload**: Support for product images and documents
- **Category Selection**: Localized category picker
- **Time Management**: Different time settings for public/private transactions
- **Address Management**: Dynamic address creation and selection
- **Shipping Integration**: Shipping provider and package size selection
- **Parcel Machine Selection**: Country-based parcel locker picker
- **Country-based Shipping**: Shipping companies filtered by buyer's country

#### Category Modal (CategoryModal.vue)
- **Localized Categories**: Categories displayed in user's language
- **Search Functionality**: Search through categories
- **Hierarchical Display**: Parent categories with subcategories
- **Transaction Type Filter**: Filter by product/service type
- **Responsive Design**: Mobile-optimized interface

#### Time Management Popups
- **TimeToJoinPopup.vue**: For public transactions
  - Time selection for others to join
  - Validation (max 365 days, 24 hours)
  - User-friendly time unit selection
- **TimeToConfirmPopup.vue**: For private transactions
  - Time selection for confirmation
  - Similar validation rules
  - Different UI messaging

#### Wallet Components
- **Index.vue**: Wallet dashboard
  - Balance display
  - Transaction history
  - Quick actions (deposit/withdraw)
- **Deposit.vue**: Deposit interface
  - Multiple payment methods
  - EveryPay integration
  - Invoice generation
- **Withdraw.vue**: Withdrawal interface
  - Bank account selection
  - Amount validation
  - Withdrawal limits

#### Chat System
- **Real-time Messaging**: Live chat functionality
- **File Sharing**: Image and document sharing
- **Message History**: Persistent chat history
- **Notification Badges**: Unread message indicators
- **Transaction Context**: Chat tied to specific transactions

### State Management Architecture

#### Vue Composition API
```javascript
// Example: Transaction creation state
const transactionData = ref({
  product: {
    transactionType: 'product',
    categoryId: null,
    title: '',
    price: 0,
    condition: 'new'
  },
  parties: {
    role: 'buyer',
    isPublic: false,
    buyer: { id: null },
    seller: { id: null }
  },
  delivery: {
    address: null,
    shipping: {
      provider: { id: null },
      packageSize: { id: null },
      payer: 'buyer',
      timeToPost: '7d'
    },
    timeToConfirm: null,
    timeToJoin: null,
    paymentDeadline: '7d'
  }
});
```

#### Inertia.js Integration
- **Server-side State**: Initial page data from Laravel
- **Client-side Navigation**: SPA-like navigation without full page reloads
- **Form Handling**: Seamless form submission and validation
- **Error Handling**: Server-side validation errors displayed in forms

#### Local Storage Management
```javascript
// Language preference
localStorage.setItem('language', 'en');

// User preferences
localStorage.setItem('user_preferences', JSON.stringify({
  theme: 'dark',
  notifications: true,
  language: 'en'
}));
```

#### Real-time Updates
- **Polling System**: Regular API calls for updates
- **Notification System**: Real-time notification handling
- **Badge Updates**: Live badge counts for unread items
- **Status Updates**: Real-time transaction status changes

### Internationalization System

#### Language Support
- **5 Languages**: English, Estonian, Russian, Latvian, Lithuanian
- **Dynamic Loading**: Languages loaded on demand
- **Fallback System**: English as default fallback
- **User Preference**: Stored in localStorage and user profile

#### Translation Structure
```javascript
// Example translation structure
export default {
  common: {
    home: 'Home',
    wallet: 'Wallet',
    transaction: 'Transaction',
    chat: 'Chat',
    profile: 'Profile'
  },
  transaction: {
    create: {
      title: 'Create Transaction',
      steps: {
        product: 'Product Details',
        parties: 'Parties',
        delivery: 'Delivery',
        review: 'Review'
      }
    },
    status: {
      pending: 'Pending',
      confirmed: 'Confirmed',
      shipped: 'Shipped',
      delivered: 'Delivered',
      completed: 'Completed'
    }
  }
};
```

#### Dynamic Language Switching
```javascript
// Language switching functionality
const switchLanguage = async (locale) => {
  // Update Vue I18n locale
  i18n.global.locale.value = locale;
  
  // Store in localStorage
  localStorage.setItem('language', locale);
  
  // Update user preference via API
  await updateUserLanguage(locale);
  
  // Reload page to get localized data
  window.location.reload();
};
```

### UI/UX Design System

#### Design Principles
- **Mobile-First**: Responsive design starting from mobile
- **Dark Mode**: Full dark mode support
- **Accessibility**: WCAG compliance considerations
- **Consistency**: Unified design language across components

#### Color System
```css
/* Primary Colors */
--ex-success: #22D15E;        /* Green */
--ex-black1: #1A1A1A;         /* Dark */
--ex-gray1: #F5F5F5;          /* Light Gray */
--ex-gray2: #E5E5E5;          /* Medium Gray */

/* Dark Mode Colors */
--dark-ex-white: #FFFFFF;     /* White */
--dark-ex-gray1: #2A2A2A;     /* Dark Gray */
--dark-ex-gray2: #3A3A3A;     /* Medium Dark Gray */
--dark-ex-black3: #CCCCCC;    /* Light Text */
```

#### Component Styling
- **Tailwind CSS**: Utility-first approach
- **Custom Components**: Reusable styled components
- **Responsive Design**: Mobile, tablet, desktop breakpoints
- **Animation**: Smooth transitions and micro-interactions

#### Icon System
- **Custom Icons**: Proprietary icon set
- **Icon Component**: Centralized icon management
- **SVG Optimization**: Optimized SVG icons
- **Accessibility**: Proper ARIA labels and descriptions

### Performance Optimization

#### Code Splitting
- **Route-based Splitting**: Pages loaded on demand
- **Component Lazy Loading**: Heavy components loaded when needed
- **Dynamic Imports**: Conditional component loading

#### Asset Optimization
- **Image Optimization**: WebP format support
- **Bundle Splitting**: Separate vendor and app bundles
- **Tree Shaking**: Unused code elimination
- **Minification**: CSS and JS minification

#### Caching Strategy
- **Browser Caching**: Static assets cached
- **API Caching**: Response caching for frequently accessed data
- **Component Caching**: Vue component caching
- **Translation Caching**: Language files cached

### Development Workflow

#### Component Development
```javascript
// Example component structure
<script setup>
import { ref, computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';

// Props and emits
const props = defineProps({
  show: Boolean,
  data: Object
});

const emit = defineEmits(['close', 'save']);

// Reactive data
const formData = ref({});
const loading = ref(false);

// Computed properties
const isValid = computed(() => {
  return formData.value.title && formData.value.price > 0;
});

// Methods
const handleSave = async () => {
  loading.value = true;
  try {
    await saveData(formData.value);
    emit('save', formData.value);
    emit('close');
  } catch (error) {
    console.error('Save failed:', error);
  } finally {
    loading.value = false;
  }
};

// Lifecycle
onMounted(() => {
  // Initialize component
});
</script>

<template>
  <BaseModal :show="show" @update:show="$emit('close')">
    <!-- Component content -->
  </BaseModal>
</template>
```

#### Testing Strategy
- **Unit Tests**: Component logic testing
- **Integration Tests**: Component interaction testing
- **E2E Tests**: Full user journey testing
- **Visual Regression**: UI consistency testing

#### Build Process
```bash
# Development
npm run dev          # Start development server
npm run watch        # Watch for changes

# Production
npm run build        # Build for production
npm run preview      # Preview production build
```

### Mobile Optimization

#### Progressive Web App (PWA)
- **Service Worker**: Offline functionality
- **Manifest**: App-like installation
- **Push Notifications**: Real-time alerts
- **App Shell**: Fast loading experience

#### Touch Optimization
- **Touch Targets**: Minimum 44px touch targets
- **Swipe Gestures**: Natural mobile interactions
- **Pull to Refresh**: Mobile-friendly refresh
- **Bottom Navigation**: Thumb-friendly navigation

#### Performance on Mobile
- **Lazy Loading**: Images and components
- **Optimized Images**: Responsive image sizing
- **Reduced Bundle Size**: Mobile-specific optimizations
- **Fast Loading**: Critical path optimization

## Security Features

### Authentication & Authorization
- **Laravel Sanctum**: Token-based authentication
- **Role-based Access**: Admin, moderator, user roles
- **Middleware Protection**: Route-level security
- **Session Management**: Device-based session control
- **Google 2FA (TOTP)**: Google Authenticator support for users
- **Admin 2FA**: Email-based two-factor codes for admin panel access

### User Verification (KYC)
- **Multi-stage Process**: Phone, address, biometric verification
- **Document Upload**: ID verification with selfie
- **Admin Review**: Manual verification approval
- **Trusted Merchant**: Special status for verified businesses

### Data Protection
- **Encryption**: Sensitive data encrypted at rest
- **CSRF Protection**: Cross-site request forgery prevention
- **XSS Protection**: Cross-site scripting prevention
- **SQL Injection**: Parameterized queries

### Access Control
- **SuspendedUserMiddleware**: Restricts suspended users to support only
- **Geo-blocking**: Location-based access restrictions
- **Device Management**: Session termination capabilities
- **Rate Limiting**: API rate limiting

## Payment Integration

### EveryPay Integration
- **Credit Card Processing**: Visa, Mastercard support
- **Webhook Handling**: Real-time payment status updates
- **Callback Management**: Success/failure redirects
- **Payment Tracking**: Complete payment lifecycle

### Bank Transfer Support
- **Direct Bank Integration**: Local bank connections
- **Invoice Generation**: B2B payment invoices
- **Manual Verification**: Admin approval for bank transfers

### Wallet System
- **Internal Balance**: User wallet management
- **Transaction Tracking**: Complete audit trail
- **Withdrawal System**: Bank account integration
- **Commission Handling**: Automatic fee calculation

## Admin Panel

### Filament PHP Integration
- **User Management**: Complete user administration
- **Transaction Monitoring**: Real-time transaction oversight
- **Category Management**: Product category administration
- **Translation Management**: Multi-language content management
- **Support System**: Ticket management and resolution
- **Shipping Management**: Companies, package sizes, parcel machines
- **Financial Configuration**: Commission configs, fee deduction configs
- **Discount System**: Discount codes and usage tracking

### Admin Resources

The following Filament resources are available in the admin panel:

| Resource | Description |
|----------|-------------|
| UserResource | User management and verification |
| UserVerificationResource | KYC verification management |
| TransactionResource | Transaction oversight and management |
| CategoryResource | Product/service category management |
| ShippingCompanyResource | Shipping provider configuration |
| ParcelMachineResource | Parcel locker management |
| DiscountCodeResource | Promotional code management |
| DiscountCodeUsageResource | Track discount code usage |
| InvitationResource | User referral tracking |
| CommissionConfigResource | Commission tier configuration |
| FeeDeductionConfigResource | Fee deduction rules |
| FinancialSettingsResource | Payment fee configuration |
| VerificationConfigResource | Verification level settings |
| KycSentenceResource | KYC verification prompts |
| TranslationResource | Multi-language content |
| LanguageResource | Supported language management |
| CountryResource | Country configuration |
| SupportTicketResource | Customer support management |
| WalletInvoiceResource | Wallet invoice management |
| WalletWithdrawalResource | Withdrawal request processing |
| GeoBlockingSettingResource | Geographic access restrictions |
| ProjectSettingResource | Platform-wide settings |

### Admin Features
- **Dashboard**: System overview and statistics
- **User Verification**: KYC approval workflow
- **Transaction Oversight**: Monitor and intervene in transactions
- **Content Management**: Static pages and translations
- **System Settings**: Platform configuration
- **Shipping Management**: Shipping companies, package sizes, parcel machines
- **Discount Codes**: Create and manage promotional codes
- **Financial Settings**: Configure payment fees and commissions
- **KYC Sentences**: Manage verification sentence prompts
- **Invitation Tracking**: Monitor user referrals

### Role-based Access
- **Super Admin**: Full system access
- **Admin**: High-level management access
- **Moderator**: Content and user moderation
- **Accountant**: Financial data access
- **Support**: Customer support tools

## Deployment

### Overview

The SafePocket platform uses a modern, automated deployment strategy that includes:
1. **CI/CD Pipeline**: GitHub Actions for automated deployments
2. **Docker Cleanup**: Automated cache management to prevent disk space issues
3. **SSL/TLS Management**: Automatic certificate renewal with Let's Encrypt

---

## 1. CI/CD Configuration with GitHub Actions

### Introduction

GitHub Actions is used to automate the deployment process on the server. With this setup, every time changes are pushed to the `new-version/dockerized` branch, the deployment process is triggered automatically on the server.

### The `deploy.yml` File

The `deploy.yml` file is located at `.github/workflows/` and contains the following configurations:

#### Part 1: Name and Triggers

```yaml
name: Deploy to Production

on:
  push:
    branches:
      - new-version/dockerized
  pull_request:
    branches:
      - new-version/dockerized
    types: [closed]
```

**Explanation:**

- **name:** The name of the workflow displayed in the GitHub Actions tab.
- **on.push:** Triggers the workflow when code is pushed to the `new-version/dockerized` branch.
- **on.pull_request:** Triggers the workflow when a Pull Request is merged into this branch.
- **types: [closed]:** Ensures execution only when the PR is closed (merged or cancelled).

#### Part 2: Jobs and Conditions

```yaml
jobs:
  deploy:
    runs-on: ubuntu-latest
    
    if: |
      github.event_name == 'push' || 
      (github.event_name == 'pull_request' && github.event.pull_request.merged == true)
```

**Explanation:**

- **runs-on:** The OS of the virtual runner (Ubuntu in this case).
- **if:** A condition ensuring the workflow only runs in two specific scenarios:
  1. When pushing directly to the branch.
  2. When a PR is actually **merged** (not just closed/cancelled).

#### Part 3: Deployment Steps

```yaml
steps:
  - name: Deploy to server
    uses: appleboy/ssh-action@v1.0.3
    with:
      host: ${{ secrets.SSH_HOST }}
      username: ${{ secrets.SSH_USER }}
      key: ${{ secrets.SSH_PRIVATE_KEY }}
      port: ${{ secrets.SSH_PORT || 22 }}
      script: |
        # Navigate to project directory
        cd ${{ secrets.PROJECT_PATH || '~/safepocket' }}
        
        # Pull latest changes
        echo "Pulling latest changes from repository..."
        git pull origin new-version/dockerized || git pull origin master
        
        # Run deployment script
        echo "Running deployment script..."
        chmod +x ./deploy.sh
        ./deploy.sh
        
        echo "Deployment completed successfully!"
```

**Explanation:**

- **uses:** Utilizes a pre-built Action to establish an SSH connection to the server.
- **secrets:** Sensitive values stored in GitHub settings:
  - `SSH_HOST`: Server IP or Domain.
  - `SSH_USER`: SSH Username.
  - `SSH_PRIVATE_KEY`: Private SSH key for authentication.
  - `SSH_PORT`: SSH Port (default 22).
  - `PROJECT_PATH`: Project path on the server (default `~/safepocket`).
- **Execution Steps:**
  1. Navigates to the project directory.
  2. Pulls the latest changes from the repository.
  3. Executes `deploy.sh`, which contains the actual deployment commands.

### GitHub Secrets Configuration

To activate this workflow, add the following Secrets in your repository settings:

1. Go to the repository on GitHub.
2. Click **Settings**.
3. Navigate to **Secrets and variables → Actions**.
4. Click **New repository secret**.

| Secret Name | Description | Example |
|:---|:---|:---|
| `SSH_HOST` | Server Address | `192.168.1.100` or `server.example.com` |
| `SSH_USER` | SSH Username | `deploy` or `root` |
| `SSH_PRIVATE_KEY` | SSH Private Key | Content of `~/.ssh/id_rsa` |
| `SSH_PORT` | Port (Optional) | `22` |
| `PROJECT_PATH` | Path (Optional) | `/opt/safepocket` |

> **Important Note:** To generate an SSH key pair:
>
> ```bash
> ssh-keygen -t rsa -b 4096 -C "github-actions"
> ```
>
> Add the public key to `~/.ssh/authorized_keys` on the server and the private key as a Secret in GitHub.

---

## 2. Automatic Docker Cache Cleanup

### Introduction

To prevent the server disk from filling up with old Docker images and containers, Crontab is used to periodically clean these files.

### Crontab 1: Buildx Cache Cleanup

```bash
0 0 * * * /usr/bin/docker buildx prune -f
```

**Explanation:**

- **`0 0 * * *`**: Runs every day at 12:00 AM (midnight).
- **`/usr/bin/docker`**: Full path to the Docker executable (ensures correct execution).
- **`buildx prune`**: Cleans the Buildx cache used for multi-architecture builds.
- **`-f`**: Force (no confirmation required).

**Why Buildx?** Buildx is an advanced tool for building Docker images (e.g., for x86_64 and ARM architectures). This process generates significant cache data that must be cleaned periodically.

### Crontab 2: Full System Cleanup

```bash
5 0 * * * /usr/bin/docker system prune -a -f
```

**Explanation:**

- **`5 0 * * *`**: Runs every day at 12:05 AM (5 minutes after midnight).
- **`system prune`**: Performs a full system cleanup.
- **`-a`**: Includes all unused images (not just dangling ones).
- **`-f`**: Force (no confirmation required).
- **Result:** Removes all unused Docker resources (images, containers, networks). **Volumes are NOT removed** to prevent data loss.

**Why the 5-minute delay?** To avoid conflicts, the second cleanup runs 5 minutes after the first one to ensure both processes complete successfully.

### Managing Crontab

**View active Crontabs:**

```bash
ssh $SERVER
crontab -l
```

**Edit Crontabs:**

```bash
ssh $SERVER
crontab -e
```

**Key Notes:**

- **Timing:** Both scripts run nightly to ensure continuous disk availability.
- **Disk Space:** Prevents the disk from being consumed by old images.
- **Full Paths:** Using `/usr/bin/docker` ensures the command works even if the PATH variable isn't set.
- **Data Safety:** Volumes are preserved to keep critical data intact.
- **Order:** Buildx cache is cleaned first, followed by general system resources.

---

## 3. SSL/TLS Configuration with Let's Encrypt & Certbot

### Introduction

Certbot is used to automatically obtain and renew SSL certificates from Let's Encrypt. These settings are configured on the `dig-srv` server in the `/opt/reverse-proxy` directory.

### Part 1: Nginx Configuration for ACME Challenge

The following block is added to `nginx.conf`:

```nginx
location /.well-known/acme-challenge/ {
    root /var/www/certbot;
    try_files $uri =404;
}
```

**Explanation:**

- **location:** The path Let's Encrypt checks to verify domain ownership.
- **root:** The directory inside the server where validation files are stored.
- **try_files:** Returns a 404 error if the file is not found.

### Part 2: Docker Compose Configuration

The `docker-compose.yml` file includes the Certbot service:

```yaml
services:
  nginx-proxy:
    image: nginx:latest
    container_name: nginx-proxy
    restart: always
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf:ro
      - ./letsencrypt:/etc/letsencrypt:ro
      - ./certbot-data:/var/www/certbot:ro
    networks:
      - shared_network

  certbot:
    image: certbot/certbot
    container_name: certbot-proxy
    entrypoint: "/bin/sh -c 'trap exit TERM; while :; do certbot renew; sleep 12h & wait $${!}; done;'"
    volumes:
      - ./letsencrypt:/etc/letsencrypt:rw
      - ./certbot-data:/var/www/certbot:rw
    networks:
      - shared_network
```

#### Nginx Service Details

- **Volumes (read-only):**
  - `nginx.conf`: Mounts the configuration file.
  - `letsencrypt`: Mounts the SSL certificates.
  - `certbot-data`: Mounts ACME challenge data.
- **Note:** Marked as `:ro` because Nginx only needs to read these files, not modify them.

#### Certbot Service Details

- **Entrypoint Logic:**
  ```bash
  /bin/sh -c 'trap exit TERM; while :; do certbot renew; sleep 12h & wait $${!}; done;'
  ```
  1. **trap exit TERM:** Ensures the container shuts down gracefully upon receiving a stop signal.
  2. **while :**: Starts an infinite loop.
  3. **certbot renew:** Checks if certificates need renewal.
  4. **sleep 12h:** Waits for 12 hours before the next check.
- **Volumes (read-write):**
  - Marked as `:rw` because Certbot needs to write new certificates and validation files.

#### Why use Volumes?

1. **Shared Access:** Allows both Nginx and Certbot to access the same files.
2. **Persistence:** Data survives container restarts.
3. **Management:** Files are accessible directly on the host.

### Directory Structure

```text
/opt/reverse-proxy/
├── nginx.conf          # Nginx Configuration
├── docker-compose.yml  # Docker Compose Configuration
├── letsencrypt/        # SSL Certificates (Volume)
└── certbot-data/       # ACME challenge data (Volume)
```

### Setup & Verification

**Start Services:**

```bash
ssh $SERVER
cd /opt/reverse-proxy
docker-compose up -d
```

**Check Status:**

```bash
# Check running containers
docker ps

# Check Certbot logs
docker logs certbot-proxy

# Check Nginx logs
docker logs nginx-proxy
```

**Manual Certificate Renewal:**

```bash
cd /opt/reverse-proxy

docker compose run --rm -p 80:80 certbot certonly --standalone --force-renewal \
  -d safepocket.eu -d chat.safepocket.eu -d mail.safepocket.eu
```

**Key Notes:**

- **Auto-Renewal:** Let's Encrypt certificates expire every 90 days. This setup checks every 12 hours and renews them automatically when needed.
- **Security:** Nginx volumes are read-only to prevent accidental modification.
- **Networking:** Both services share the `shared_network` to communicate.

---

## 4. Deployment Summary

These three sections improve the system by providing:

1. **CI/CD:** Automatic deployment upon code changes.
2. **Docker Cleanup:** Prevention of disk space issues.
3. **SSL/TLS:** Automatic security certificate management.

All configurations operate automatically without the need for manual intervention.

### Docker Configuration
- **Multi-container Setup**: Web, database, redis, nginx
- **Development Environment**: Docker Compose for local development
- **Production Ready**: Optimized production containers
- **SSL Support**: Let's Encrypt integration

### Environment Configuration
- **Environment Variables**: Secure configuration management
- **Database Migrations**: Version-controlled schema changes
- **Asset Compilation**: Vite build process
- **Cache Management**: Redis and file caching

### Monitoring & Logging
- **Application Logs**: Laravel logging system
- **Error Tracking**: Custom error handling
- **Performance Monitoring**: Response time tracking
- **User Activity**: Audit trail maintenance

## Operations & Maintenance

### SSL Certificate Renewal

SSL certificates are managed via Let's Encrypt. Certificate files are located at:
- **Certificate**: `/etc/letsencrypt/live/chat.safepocket.eu/fullchain.pem`
- **Private Key**: `/etc/letsencrypt/live/chat.safepocket.eu/privkey.pem`

#### Renew SSL Certificates

```bash
cd /opt/reverse-proxy

docker compose run --rm -p 80:80 certbot certonly --standalone --force-renewal \
  -d safepocket.eu -d chat.safepocket.eu -d mail.safepocket.eu
```

### Chatwoot (Live Chat Service)

Chatwoot provides live chat support functionality and is deployed separately.

#### Update Chatwoot Service

```bash
cd /opt/chatwoot

docker compose down
docker compose pull
docker compose up -d
```

#### Chatwoot Configuration
- **URL**: https://chat.safepocket.eu
- **Integration**: Via `Chatwoot.vue` component on landing pages
- **Website Token**: Configured in the Vue component

### Production Docker Services

The production environment runs the following services:
- **app**: Main Laravel application container
- **worker**: Queue worker for background jobs
- **ssr**: Inertia SSR server (Node.js, port 13714)
- **nginx**: Web server (exposed internally, reverse proxy handles external traffic)
- **mysql**: MySQL 8.0 database
- **redis**: Redis for caching and queues
- **certbot**: SSL certificate management

#### SSR Service Configuration

The SSR service runs the Inertia SSR server for server-side rendering of Vue components:

```yaml
# docker-compose.prod.yml
ssr:
  build:
    context: .
    dockerfile: Dockerfile
  container_name: safepocket_ssr_prod
  working_dir: /var/www
  command: node bootstrap/ssr/ssr.js
  env_file:
    - .env
  expose:
    - "13714"
  depends_on:
    - app
  networks:
    - safepocket
  restart: unless-stopped
```

**Required Environment Variables for SSR:**
```env
INERTIA_SSR_ENABLED=true
INERTIA_SSR_URL=http://ssr:13714
```

> **Note:** In Docker, the SSR URL uses the service name `ssr` instead of `127.0.0.1` because containers communicate via Docker's internal network.

#### SSR Service Commands

```bash
# View SSR logs
docker compose -f docker-compose.prod.yml logs -f ssr

# Restart SSR service
docker compose -f docker-compose.prod.yml restart ssr

# Check if SSR is running
docker compose -f docker-compose.prod.yml ps ssr
```

#### Production Commands

```bash
# View logs
docker compose -f docker-compose.prod.yml logs -f app

# Restart services
docker compose -f docker-compose.prod.yml restart

# Run artisan commands
docker compose -f docker-compose.prod.yml exec app php artisan <command>

# Run migrations
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Clear caches
docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
docker compose -f docker-compose.prod.yml exec app php artisan config:clear
docker compose -f docker-compose.prod.yml exec app php artisan view:clear
```

### Backup & Recovery

#### Database Backup

##### Manual Backup
```bash
# Backup database
docker compose -f docker-compose.prod.yml exec mysql mysqldump -u root -p safepocket > backup.sql

# Restore database
docker compose -f docker-compose.prod.yml exec -T mysql mysql -u root -p safepocket < backup.sql
```

##### Automated Backup System

The platform includes automated scripts for backing up MySQL databases running in Docker containers and uploading them to S3-compatible object storage.

**System Components:**
- **`get_backup_and_upload_to_s3.sh`** - Creates MySQL backups and uploads them to S3
- **`remove_previous_backups.sh`** - Manages backup retention by removing old files

###### get_backup_and_upload_to_s3.sh

Creates a compressed backup of all MySQL databases from a Docker container and uploads it to S3-compatible storage.

**Features:**
- Dumps all databases from the `safepocket_mysql_prod` Docker container
- Compresses backups using gzip
- Uploads to S3-compatible object storage (configured for Hetzner)
- Timestamps each backup file
- Logs all operations with timestamps

**Usage:**
```bash
bash get_backup_and_upload_to_s3.sh [USERNAME] [PASSWORD]
```

**Arguments:**
- `USERNAME` - MySQL username (typically `root`)
- `PASSWORD` - MySQL password

**Configuration:**
- `S3_BUCKET` - S3 bucket path: `s3://safepocket/backups/`
- `S3_URL` - Object storage endpoint: `https://hel1.your-objectstorage.com`
- `FILE_PATH` - Local backup directory: `/opt/backup/mysql/files`
- `INSTANCE_NAME` - Docker container name: `safepocket_mysql_prod`

**Output:**
- Backup files named: `safepocket_mysql_prod_backup_YYYY-MM-DD_HH-MM-SS.sql.gz`
- Logs written to stdout (redirected via cron)

###### remove_previous_backups.sh

Maintains a rolling window of backup files by removing the oldest backup when the count exceeds the threshold.

**Features:**
- Keeps a maximum of 48 backup files (2 days of hourly backups)
- Removes only the oldest file when limit is exceeded
- Logs deletion actions

**Configuration:**
- `FILE_PATH` - Backup directory: `/opt/backup/mysql/files`
- `KEEP_FILE_COUNT` - Maximum files to retain: `48`

###### Cron Schedule

```bash
# Full backup every hour at minute 0
0 * * * * bash /opt/backup/mysql/get_backup_and_upload_to_s3.sh root dbpassword* >> /opt/backup/mysql/log/backup.log 2>&1

# Cleanup every hour at minute 30
30 * * * * bash /opt/backup/mysql/remove_previous_backups.sh >> /opt/backup/mysql/log/remove_bakcup.log 2>&1
```

This schedule provides:
- Hourly backups with 30-minute offset between backup and cleanup
- 48 hours of backup retention (48 hourly backups)
- Complete operation logging

###### Directory Structure

```
/opt/backup/mysql/
├── get_backup_and_upload_to_s3.sh
├── remove_previous_backups.sh
├── files/                          # Backup storage directory
│   └── safepocket_mysql_prod_backup_*.sql.gz
└── log/
    ├── backup.log                  # Backup operation logs
    └── remove_bakcup.log           # Cleanup operation logs
```

###### Prerequisites

- Docker with running MySQL container named `safepocket_mysql_prod`
- AWS CLI configured with S3-compatible storage credentials
- Sufficient disk space in `/opt/backup/mysql/files`
- Bash shell
- `gzip` utility
- `mysqldump` available in Docker container

###### AWS CLI Configuration

Ensure AWS CLI is configured with credentials for the S3-compatible storage:

```bash
aws configure set aws_access_key_id YOUR_ACCESS_KEY
aws configure set aws_secret_access_key YOUR_SECRET_KEY
```

###### Error Handling

- Backup script exits with status 1 if `mysqldump` fails
- All errors are logged with timestamps
- S3 upload failures are logged but don't stop the script

###### Security Notes

> [!WARNING]
> **Important Security Considerations:**
> - MySQL password is visible in cron job and process list
> - Consider using MySQL configuration file (`~/.my.cnf`) instead
> - Ensure log files have restricted permissions (600)
> - Rotate logs periodically to prevent disk space issues
> - Secure S3 bucket with appropriate access policies

###### Monitoring

Check logs regularly:
```bash
# View backup logs
tail -f /opt/backup/mysql/log/backup.log

# View cleanup logs
tail -f /opt/backup/mysql/log/remove_bakcup.log
```

###### Troubleshooting

**Backup fails:**
- Verify Docker container is running: `docker ps | grep safepocket_mysql_prod`
- Check MySQL credentials
- Verify disk space: `df -h /opt/backup/mysql/files`

**S3 upload fails:**
- Test AWS CLI configuration: `aws s3 ls --endpoint-url https://hel1.your-objectstorage.com`
- Verify network connectivity to endpoint
- Check S3 bucket permissions

**Cleanup not working:**
- Verify file count: `ls /opt/backup/mysql/files | wc -l`
- Check script permissions: `ls -l remove_previous_backups.sh`

#### Storage Backup
```bash
# Use the provided backup script
./backup-storage.sh

# Restore storage
./restore-storage.sh
```

## Development Setup

### Prerequisites
- Docker and Docker Compose
- Node.js 18+
- PHP 8.2+
- Composer

### Local Development
```bash
# Clone repository
git clone <repository-url>
cd safepocket

# Start Docker containers
docker-compose up -d

# Install dependencies
composer install
npm install

# Run migrations and seeders
php artisan migrate --seed

# Import translations to database
php artisan translations:import

# Build frontend assets
npm run dev

# Access application
http://localhost


# login this this test user:
skhammari@gmail.com
password: 12345678
```

> **Note:** A database dump will be provided to developers for initial setup. Import it after running migrations to have pre-populated data including translations, categories, shipping providers, and other essential records.

### Local SSR Development

To run SSR locally for testing landing page SEO rendering:

#### Step 1: Build SSR Bundle
```bash
# Build both client and SSR bundles
npm run build
```

This runs `vite build && vite build --ssr` which generates:
- Client bundle: `public/build/`
- SSR bundle: `bootstrap/ssr/ssr.js`

#### Step 2: Start SSR Server
```bash
# Start the SSR server (in a separate terminal)
php artisan inertia:start-ssr

# Or run Node directly
node bootstrap/ssr/ssr.js
```

The SSR server will start on port `13714`.

#### Step 3: Configure Environment
```bash
# Add to your .env file
INERTIA_SSR_ENABLED=true
INERTIA_SSR_URL=http://127.0.0.1:13714
```

#### Step 4: Verify SSR is Working
1. Visit the landing page in your browser
2. View page source (Ctrl+U or Cmd+U)
3. You should see pre-rendered HTML content instead of empty `<div id="app"></div>`

#### SSR Development Tips

**Disable SSR for Development:**
If SSR causes issues during development, disable it:
```env
INERTIA_SSR_ENABLED=false
```

**Rebuild SSR After Changes:**
After modifying SSR-enabled components, rebuild the SSR bundle:
```bash
npm run build
# Then restart the SSR server
```

**Adding New SSR-Enabled Pages:**
To enable SSR for additional pages, edit `resources/js/ssr.js`:
```javascript
import NewPage from './Pages/NewPage.vue'

const pages = {
    'landing2': LandingPage,
    'Landing2': LandingPage,
    'NewPage': NewPage,  // Add new page here
}
```

### Available Commands
```bash
# Database operations
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed

# Frontend development
npm run dev          # Development build
npm run build        # Production build
npm run watch        # Watch for changes

# Laravel commands
php artisan serve    # Start development server
php artisan tinker   # Interactive shell
php artisan queue:work # Process background jobs
```

### Testing
```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=TransactionTest

# Run with coverage
php artisan test --coverage
```

## Custom Artisan Commands

SafePocket includes several custom Artisan commands for managing the platform. These commands are essential for development, maintenance, and testing.

### Translation Management Commands

#### Import Translations
```bash
# Import all translations from JS files to database
php artisan translations:import

# Import specific locale only
php artisan translations:import --locale=en

# Clear existing translations before import
php artisan translations:import --clear

# Import specific locale and clear existing
php artisan translations:import --locale=et --clear
```

**Purpose**: Developers can add translations to the JS files in `resources/js/lang/` directory, but these need to be imported to the database to be used by the application.

**How it works**:
1. Reads JS translation files from `resources/js/lang/`
2. Parses JavaScript objects and converts them to valid JSON
3. Imports translations into the `translations` table
4. Clears translation cache for immediate availability
5. Supports nested translation keys (e.g., `common.home`)

**Translation Model**: The `Translation` model manages all translations with caching for performance:
- **Caching**: 7-day cache for translations
- **Active Status**: Only active translations are served
- **Key-Value Storage**: Hierarchical key structure
- **Locale Support**: Multiple language support


### Category Management Commands

#### Recalculate Category Sort Order
```bash
# Recalculate sort order for all categories
php artisan categories:recalculate-sort-order

# Recalculate for specific type only
php artisan categories:recalculate-sort-order --type=product

# Recalculate for subcategories of specific parent
php artisan categories:recalculate-sort-order --parent=1

# Dry run to see what would be changed
php artisan categories:recalculate-sort-order --dry-run
```

**Purpose**: Maintains proper sort order for categories based on type and parent relationships.

### User Management Commands

#### User Verification Management
```bash
# Show verification status for all users
php artisan user:verification status

# Show status for specific user
php artisan user:verification status 123

# Upgrade user verification level
php artisan user:verification upgrade 123 --level=2

# Downgrade user verification level
php artisan user:verification downgrade 123 --level=1

# Approve user verification
php artisan user:verification approve 123

# Reject user verification
php artisan user:verification reject 123

# List all users with verification status
php artisan user:verification list
```

#### Update User Statistics
```bash
# Update stats for all users
php artisan users:update-stats

# Update stats for specific user
php artisan users:update-stats --user=123
```

**Purpose**: Manages user verification levels and updates transaction statistics.

### Wallet Management Commands

#### Add Wallet Balance
```bash
# Add balance to user wallet
php artisan wallet:add-balance --user=123 --amount=100.00 --description="Test deposit"
```

#### Reset Wallet Data
```bash
# Reset all wallet data (with confirmation)
php artisan wallet:reset

# Force reset without confirmation
php artisan wallet:reset --force
```

**⚠️ Warning**: The reset command permanently deletes:
- All wallet transactions
- All wallet invoices
- All transaction receipts
- All wallet-related notifications
- Resets all user balances to 0

### Transaction Management Commands

#### Delete All Transactions
```bash
# Delete all transactions (with confirmation)
php artisan transactions:delete-all

# Force delete without confirmation
php artisan transactions:delete-all --force
```

**⚠️ Warning**: This command permanently deletes all transaction data including:
- All transactions
- All wallet transactions
- All payment details
- All shipping data
- All messages and disputes
- All transaction history

#### Test Transaction Status
```bash
# Test transaction status changes
php artisan transaction:test-status
```

#### Migrate Transaction Deadlines
```bash
# Migrate existing transactions to new deadline system
php artisan transactions:migrate-deadlines
```

### Testing Commands

#### Create Test Transaction
```bash
# Create a test transaction
php artisan app:create-test-transaction
```

#### Test Email Functionality
```bash
# Send test emails with fake transaction data
php artisan mail:test

# Test invoice email with PDF attachments
php artisan test:invoice-email

# Test PDF generation for invoices
php artisan test:invoice-pdf
```

#### Test Push Notifications
```bash
# Send test push notification to specific user
php artisan push:test --user=123

# Send test Firebase notification
php artisan firebase:send-test-notification --user-id=123

# Send to all users with FCM tokens
php artisan firebase:send-test-notification --all

# Send custom notification
php artisan firebase:send-test-notification --title="Test" --body="Test message"
```

#### Test Notifications
```bash
# Send all notification types to specific user
php artisan notifications:send-all --user=123
```

### Firebase Setup Commands

#### Setup Firebase Service Account
```bash
# Setup Firebase service account for push notifications
php artisan firebase:setup-service-account

# Provide JSON content directly
php artisan firebase:setup-service-account --json='{"type":"service_account",...}'

# Provide file path
php artisan firebase:setup-service-account --file=/path/to/service-account.json
```

### Device Management Commands

#### Cleanup Duplicate Devices
```bash
# Clean up duplicate devices for all users
php artisan devices:cleanup-duplicates

# Clean up for specific user
php artisan devices:cleanup-duplicates --user=123
```

### Tour Management Commands

#### Reset User Tours
```bash
# Reset onboarding tours for all users
php artisan tour:reset

# Reset for specific user
php artisan tour:reset --user=123
```

### Development Commands

#### Create Filament User
```bash
# Create new Filament admin user
php artisan make:filament-user
```

#### Create Test Classes
```bash
# Create new test class
php artisan make:test TransactionTest

# Create Pest test
php artisan pest:test TransactionTest
```

### Command Usage Examples

#### Translation Workflow
```bash
# 1. Developer adds translations to JS files
# Edit resources/js/lang/en.js, et.js, etc.

# 2. Import translations to database
php artisan translations:import

# 3. Clear cache if needed
php artisan cache:clear
```

#### Category Management Workflow
```bash
# 1. Add new categories via admin panel or seeder
# 2. Recalculate sort order
php artisan categories:recalculate-sort-order

# 3. Verify changes with dry run
php artisan categories:recalculate-sort-order --dry-run
```

#### User Management Workflow
```bash
# 1. Check user verification status
php artisan user:verification status 123

# 2. Approve verification if needed
php artisan user:verification approve 123

# 3. Update user statistics
php artisan users:update-stats --user=123
```

#### Testing Workflow
```bash
# 1. Create test transaction
php artisan app:create-test-transaction

# 2. Test email functionality
php artisan mail:test

# 3. Test push notifications
php artisan push:test --user=123

# 4. Run full test suite
php artisan test
```

### Command Safety Features

#### Confirmation Prompts
Many destructive commands include confirmation prompts:
- `wallet:reset`
- `transactions:delete-all`

#### Force Flags
Use `--force` flag to skip confirmations (use with caution):
```bash
php artisan wallet:reset --force
php artisan transactions:delete-all --force
```

#### Dry Run Mode
Some commands support dry run to preview changes:
```bash
php artisan categories:recalculate-sort-order --dry-run
```

### Command Monitoring

#### Logging
All commands log their activities to Laravel's log system:
- Check `storage/logs/laravel.log` for command execution logs
- Commands include timestamps and detailed output

#### Error Handling
Commands include comprehensive error handling:
- Database transaction rollback on errors
- Detailed error messages
- Proper exit codes for scripting

### Integration with CI/CD

These commands can be integrated into deployment pipelines:

```bash
# Deployment script example
#!/bin/bash
php artisan migrate --force
php artisan translations:import
php artisan categories:recalculate-sort-order
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Additional Features

### Discount Code System

The platform supports promotional discount codes that reduce platform commission fees.

#### Discount Code Types

**Time-based Codes:**
- Valid within a specific date range
- Can be claimed by multiple users
- No usage limit per user

**Count-based Codes:**
- Limited total number of uses
- Tracked via `current_usage_count` vs `max_usage_count`
- Can be claimed and stored for future use

#### Discount Service

The `DiscountService` class handles:
- Code validation for claiming
- Code validation for transaction application
- Usage tracking and limits
- Available codes retrieval for users

```php
// Validate a code for claiming
$result = $discountService->validateDiscountCodeForClaiming($code, $user);

// Get available codes for a user's transaction
$codes = $discountService->getAvailableDiscountCodesForTransaction($user);
```

### User Invitation System

Users can invite others to join the platform:
- Invitation emails sent with unique tokens
- Tracking of invitation acceptance
- Referral relationship stored (`referred_by` on User model)

### KYC Sentence Verification

Dynamic sentence prompts for video verification:
- Admin-configurable sentences
- Multi-language support via translations
- Random sentence selection for verification videos

### Multi-language Support
- **Dynamic Language Switching**: Real-time language changes
- **Category Localization**: Product categories in user's language
- **Admin Translation Management**: Easy translation updates
- **Fallback System**: Graceful degradation for missing translations

### Mobile Optimization
- **Responsive Design**: Mobile-first approach
- **Touch-friendly Interface**: Optimized for touch devices
- **Progressive Web App**: PWA capabilities
- **Offline Support**: Basic offline functionality

### Performance Optimization
- **Lazy Loading**: Component and image lazy loading
- **Caching Strategy**: Multi-level caching system
- **Asset Optimization**: Minified and compressed assets
- **Database Optimization**: Efficient queries and indexing

### Scalability Considerations
- **Microservices Ready**: Modular architecture
- **Queue System**: Background job processing
- **Horizontal Scaling**: Load balancer ready
- **Database Sharding**: Prepared for data partitioning

---

## Support & Maintenance

### Documentation Updates
This documentation should be updated with each major feature release or architectural change.

### Version Control
- **Git Flow**: Feature branch workflow
- **Semantic Versioning**: Version numbering system
- **Release Notes**: Detailed change documentation

### Monitoring
- **Health Checks**: System status monitoring
- **Performance Metrics**: Response time and throughput
- **Error Rates**: Application error tracking
- **User Analytics**: Usage pattern analysis

### Quick Reference Commands

#### SSL Certificate Renewal
```bash
cd /opt/reverse-proxy
docker compose run --rm -p 80:80 certbot certonly --standalone --force-renewal \
  -d safepocket.eu -d chat.safepocket.eu -d mail.safepocket.eu
```

#### Update Chatwoot Service
```bash
cd /opt/chatwoot
docker compose down
docker compose pull
docker compose up -d
```

#### Common Maintenance Tasks
```bash
# Clear all caches
php artisan cache:clear && php artisan config:clear && php artisan view:clear

# Import translations after updates
php artisan translations:import

# Update parcel machine data
php artisan db:seed --class=ParcelMachineSeeder

# Check queue status
php artisan queue:monitor
```

For technical support or questions about this documentation, please contact the development team.

---

*Last updated: Fri 28 November 2025*
