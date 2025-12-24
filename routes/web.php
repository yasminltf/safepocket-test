<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GoogleTwoFactorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\AgreementController;
use App\Http\Controllers\PrivacyController;
use App\Models\Language;
use App\Models\Page;
use App\Http\Controllers\TermsController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\UserVerificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\PrivateFileController;
use App\Models\LandingPageSetting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProblemReportController;
use App\Http\Controllers\SitemapController;
use Stevebauman\Location\Facades\Location;

Route::get('/', function () {
    // return Inertia::render('Welcome', [
    //     'canLogin' => Route::has('login'),
    //     'canRegister' => Route::has('register'),
    //     'laravelVersion' => Application::VERSION,
    //     'phpVersion' => PHP_VERSION,
    // ]);

    $languages = Language::isActive()->orderBy('order')->get();

    $suggestedLanguage = 'en';

    try {
        $clientIp = request()->ip();

        // Get user's location
        $location = Location::get($clientIp);

        $userCountryCode = $location->countryCode;

        $countryToLangMap = [
            'EE' => 'et', // Estonia country code
        ];

        $languageKey = $countryToLangMap[strtoupper($userCountryCode)] ?? strtolower($userCountryCode);

        $languageCode = $languages->where('key', $languageKey)->first()->key ?? null;

        if ($languageCode) {
            $suggestedLanguage = $languageCode;
        }

    } catch (\Throwable $th) {
        // ignore suggestion if have error
    }
    $convertPathsToUrls = function (&$data) use (&$convertPathsToUrls) {
        $assetKeys       = ['icon', 'file', 'image']; // Only these keys are converted to URLs
        $defaultAssetDir = 'images';

        // Helper: convert a single path string to a full URL
        $toUrl = function ($path) use ($defaultAssetDir) {

            if (empty($path) || !is_string($path)) return $path; // skip empty or non-string

            return Str::startsWith(ltrim($path, '/'), $defaultAssetDir . '/')
                ? asset($path) // local default folder
                : Storage::disk('public')->url($path); // public storage
        };

        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                if (in_array($key, $assetKeys)) {
                    // Multi-language object: convert each language value
                    foreach ($value as &$langValue) $langValue = $toUrl($langValue);
                } else {
                    // Recurse into nested arrays
                    $convertPathsToUrls($value);
                }
            } elseif (in_array($key, $assetKeys)) {
                // Single string file path
                $value = $toUrl($value);
            }
        }
    };


    return Inertia::render(
        'Landing2',
        [
            'settings' => function () use ($convertPathsToUrls)
            {
                $settings = LandingPageSetting::first();
                if (!$settings) return null;

                $settingsArray = $settings->toArray();
                $convertPathsToUrls($settingsArray);

                return $settingsArray;
            },
            'footerPages' => Page::select('slug', 'label', 'position')->where('show_in_footer', true)->orderBy('position')->get()->toArray(),
            'languages' => $languages,
            'suggestedLanguage' => $suggestedLanguage,
            'user' => Auth::user(),
        ]
    );
});

// Public legal routes
Route::get('/page/{slug}', [PageController::class, 'handle'])->name('page');
Route::get('/pages/index', [PageController::class, 'getStaticPages'])->name('pages.index');

//Route::get('/agreement', [PageController::class, 'handle'])->name('agreement');
//Route::get('/privacy-policy', [PageController::class, 'handle'])->name('privacy-policy');
//Route::get('/account-deletion-instructions', [PageController::class, 'handle'])->name('account-deletion-instructions');
//Route::get('/terms-and-conditions', [PageController::class, 'handle'])->name('terms-and-conditions');
//Route::get('/terms-of-use', [PageController::class, 'handle'])->name('terms-of-use');
//Route::get('/dispute-policy', [PageController::class, 'handle'])->name('dispute-policy');
//Route::get('/shipping-responsibility', [PageController::class, 'handle'])->name('shipping-responsibility');

// Terms and conditions routes
Route::get('/terms/accept', [TermsController::class, 'show'])->name('terms.show');
Route::post('/terms/accept', [TermsController::class, 'accept'])->name('terms.accept');

// CSRF token refresh route
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('csrf.token');

// Report a Problem routes
Route::get('/report-problem', [ProblemReportController::class, 'index'])->name('report-problem.index');
Route::post('/report-problem', [ProblemReportController::class, 'store'])->name('report-problem.store')->middleware('throttle:5,1');

Route::middleware(['auth', 'terms.accepted', 'suspended'])->group(function () {
    // Main routes
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Resource routes
    // Route::resource('wallet', WalletController::class);
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::post('/wallet/deposit', [WalletController::class, 'processDeposit'])->name('wallet.deposit.process');
    Route::post('/wallet/deposit/invoice', [WalletController::class, 'createInvoice'])->name('wallet.deposit.invoice');

    // EveryPay payment routes
    Route::post('/wallet/deposit/everypay', [WalletController::class, 'initiateEveryPayPayment'])->name('wallet.deposit.everypay');
    Route::get('/wallet/deposit/everypay/callback', [WalletController::class, 'everyPayCallback'])->name('wallet.deposit.everypay.callback');
    Route::get('/wallet/deposit/everypay/success/{payment_reference}', [WalletController::class, 'everyPaySuccess'])->name('wallet.deposit.everypay.success');
    Route::get('/wallet/deposit/everypay/failure/{payment_reference}', [WalletController::class, 'everyPayFailure'])->name('wallet.deposit.everypay.failure');
    Route::get('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');
    Route::get('/wallet/withdraw/preview', [WalletController::class, 'preWithdraw'])->name('wallet.withdraw.preview');
    Route::post('/wallet/withdraw/process', [WalletController::class, 'processWithdrawal'])->name('wallet.withdraw.process');
    Route::post('/wallet/withdraw/success', [WalletController::class, 'withdrawSuccess'])->name('wallet.withdraw.success');
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('/transaction/create', [TransactionController::class, 'create'])->name('transaction.create');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction/success', [TransactionController::class, 'success'])->name('transaction.success');
    Route::get('/t/{shortCode}', [TransactionController::class, 'showByShortCode'])->name('transaction.short');
    Route::get('/transaction/{referenceCode}', [TransactionController::class, 'show'])->name('transaction.show');
    Route::get('/transaction/{referenceCode}/payment', [TransactionController::class, 'payment'])->name('transaction.payment');
    Route::post('/transaction/{referenceCode}/pay', [TransactionController::class, 'processPayment'])->name('transaction.pay');
    Route::post('/transaction/{referenceCode}/pay/invoice', [TransactionController::class, 'createPaymentInvoice'])->name('transaction.pay.invoice');
    Route::post('/transaction/pay/online-banking', [TransactionController::class, 'initiatePayment'])->name('transaction.pay.online-banking');
    Route::post('/transaction/pay/online-banking/callback', [TransactionController::class, 'onlineBankingPaymentCallback'])->name('transaction.pay.online-banking.callback');
    Route::get('/transaction/payment/everypay/callback', [TransactionController::class, 'transactionPaymentCallback'])->name('transaction.payment.everypay.callback');
    Route::get('/transaction/payment/everypay/success/{payment_reference}', [TransactionController::class, 'transactionPaymentSuccess'])->name('transaction.payment.everypay.success');
    Route::get('/transaction/payment/everypay/failure/{payment_reference}', [TransactionController::class, 'transactionPaymentFailure'])->name('transaction.payment.everypay.failure');
    Route::get('/transaction/receipt/{receiptNumber}/download', [TransactionController::class, 'downloadReceipt'])->name('transaction.receipt.download');
    Route::get('/transaction/invoice/{invoiceNumber}/download', [TransactionController::class, 'downloadInvoice'])->name('transaction.invoice.download');
    Route::get('/transaction/payment/success', [TransactionController::class, 'paymentSuccess'])->name('transaction.payment.success.show');
    Route::post('/transaction/payment/success', [TransactionController::class, 'paymentSuccess'])->name('transaction.payment.success');
    Route::post('/transaction/{referenceCode}/confirm', [TransactionController::class, 'confirm'])->name('transaction.confirm');
    Route::post('/transaction/{referenceCode}/refuse', [TransactionController::class, 'refuse'])->name('transaction.refuse');
    Route::post('/transaction/{referenceCode}/cancel', [TransactionController::class, 'cancel'])->name('transaction.cancel');
    Route::post('/transaction/{referenceCode}/close', [TransactionController::class, 'close'])->name('transaction.close');
    Route::post('/transaction/{referenceCode}/report', [TransactionController::class, 'report'])->name('transaction.report');
    Route::get('/transaction/api/recent-users', [TransactionController::class, 'recentUsers'])->name('transaction.api.recent-users');
    Route::get('/transaction/api/addresses/{role}/{partiesId}', [TransactionController::class, 'getAddresses'])->name('transaction.api.addresses');
    Route::get('/transaction/api/shipping-providers', [TransactionController::class, 'getShippingProviders'])->name('transaction.api.shipping-providers');
    Route::get('/transaction/api/package-sizes/{providerId}', [TransactionController::class, 'getPackageSizes'])->name('transaction.api.package-sizes');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{transactionId}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{transactionId}/message', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/{transactionId}/files', [ChatController::class, 'sendFiles'])->name('chat.send.files');
    Route::get('/api/chat-files/{filePath}', [ChatController::class, 'getChatFile'])->name('chat.files.get')->where('filePath', '.*');
    Route::get('/api/chat-files-image/{filePath}', [ChatController::class, 'getChatFileImage'])->name('chat.files.image')->where('filePath', '.*');
    Route::get('/api/shipping-receipts/{filePath}', [TransactionController::class, 'getShippingReceipt'])->name('shipping.receipts.get')->where('filePath', '.*');
    Route::get('/chat/transaction/{referenceCode}', [ChatController::class, 'createOrGetChat'])->name('chat.transaction');
    Route::get('/transaction/{referenceCode}/edit', [TransactionController::class, 'edit'])->name('transaction.edit');
    Route::put('/transaction/{referenceCode}', [TransactionController::class, 'update'])->name('transaction.update');
    Route::put('/transaction/{referenceCode}/service', [TransactionController::class, 'updateService'])->name('transaction.update.service');
    Route::get('/transaction/{referenceCode}/replicate', [TransactionController::class, 'replicate'])->name('transaction.replicate');
    Route::get('/api/transaction-files/{filePath}', [TransactionController::class, 'getTransactionFile'])->name('transaction.files.get');

    // Admin routes for transaction files (with admin authentication)
    Route::get('/admin/files/{filePath}', [\App\Http\Controllers\Admin\FileController::class, 'getFile'])
        ->where('filePath', '.*')
        ->name('admin.files.get')
        ->middleware('admin');

    // Admin dispute management route
    Route::get('/admin/disputes/{disputeId}/manage-chat', [\App\Http\Controllers\Admin\DisputeChatController::class, 'show'])
        ->name('admin.disputes.manage-chat')
        ->middleware('admin');

    // Admin transaction chat management route
    Route::get('/admin/transactions/{transactionId}/manage-chat', [\App\Http\Controllers\Admin\TransactionChatController::class, 'show'])
        ->name('admin.transactions.manage-chat')
        ->middleware('admin');

    // Dispute routes
    Route::post('/transaction/{referenceCode}/dispute/open', [DisputeController::class, 'open'])->name('dispute.open');
    Route::post('/transaction/{transactionId}/dispute/cancel', [DisputeController::class, 'cancel'])->name('dispute.cancel');
    Route::get('/dispute/{transactionId}', [DisputeController::class, 'show'])->name('dispute.show');
    Route::post('/dispute/{transactionId}/message', [DisputeController::class, 'sendMessage'])->name('dispute.send');
    Route::post('/dispute/{transactionId}/files', [DisputeController::class, 'sendFiles'])->name('dispute.send.files');
    Route::get('/api/dispute/{transactionId}/messages', [DisputeController::class, 'getMessages'])->name('dispute.messages');
    Route::get('/api/transaction/{referenceCode}/dispute-messages', [DisputeController::class, 'getDisputeMessageTemplates'])->name('dispute.templates');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/personal-information', [ProfileController::class, 'personalInformation'])->name('profile.personal-information');
    Route::post('/profile/personal-information', [ProfileController::class, 'updatePersonalInfo'])->name('profile.update-personal-info');
    Route::post('/profile/switch-user-type', [ProfileController::class, 'switchUserType'])->name('profile.switch-user-type');
    Route::post('/profile/profile-image', [ProfileController::class, 'updateProfileImage'])->name('profile.update-profile-image');
    Route::get('/profile/level', [ProfileController::class, 'level'])->name('profile.level');
    Route::get('/profile/verification', [ProfileController::class, 'verification'])->name('profile.verification');
    Route::get('/profile/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::get('/profile/address/{id}', [ProfileController::class, 'addressDetail'])->name('profile.address.detail');
    Route::get('/profile/bank', [ProfileController::class, 'bank'])->name('profile.bank');

    // Bank account API routes
    Route::get('/api/bank-accounts', [\App\Http\Controllers\BankAccountController::class, 'index'])->name('api.bank-accounts.index');
    Route::post('/api/bank-accounts', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('api.bank-accounts.store');
    Route::delete('/api/bank-accounts/{bankAccount}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('api.bank-accounts.destroy');
    Route::get('/api/addresses', [ProfileController::class, 'getAddressesApi'])->name('api.addresses.index');
    Route::post('/api/verification-address', [ProfileController::class, 'storeVerificationAddress'])->name('api.verification-address.store');
    Route::get('/api/verification-address', [ProfileController::class, 'getVerificationAddressApi'])->name('api.verification-address.show');
    Route::get('/profile/passport-verification', [ProfileController::class, 'passportVerification'])->name('profile.passport-verification');
    Route::get('/profile/national-id-verification', [ProfileController::class, 'nationalIdVerification'])->name('profile.national-id-verification');
    Route::get('/profile/driver-license-verification', [ProfileController::class, 'driverLicenseVerification'])->name('profile.driver-license-verification');
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');

    // Discount code routes
    Route::post('/api/discount-codes/validate', [\App\Http\Controllers\DiscountCodeController::class, 'validateCode'])->name('api.discount-codes.validate');
    Route::get('/api/discount-codes/history', [\App\Http\Controllers\DiscountCodeController::class, 'getUserHistory'])->name('api.discount-codes.history');
    Route::get('/api/discount-codes/active', [\App\Http\Controllers\DiscountCodeController::class, 'getActiveCodes'])->name('api.discount-codes.active');
    Route::get('/api/discount-codes/my-codes', [\App\Http\Controllers\DiscountCodeController::class, 'getMyCodes'])->name('api.discount-codes.my-codes');
    Route::get('/api/discount-codes/{codeId}/usages', [\App\Http\Controllers\DiscountCodeController::class, 'getCodeUsages'])->name('api.discount-codes.code-usages');

    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::get('/profile/devices', [ProfileController::class, 'devices'])->name('profile.devices');
    Route::post('/profile/update-language', [ProfileController::class, 'updateLanguage'])->name('profile.update-language');
    Route::post('/profile/devices/{deviceId}/terminate', [ProfileController::class, 'terminateSession'])->name('profile.devices.terminate');
    Route::post('/profile/devices/terminate-all-other', [ProfileController::class, 'terminateAllOtherDevices'])->name('profile.devices.terminate-all-other');
    Route::get('/profile/discount-codes', [ProfileController::class, 'discountCodes'])->name('profile.discount-codes');

    // Account deletion routes
    Route::get('/profile/delete-account', [ProfileController::class, 'deleteAccount'])->name('profile.delete-account');
    Route::post('/profile/delete-account/check-status', [ProfileController::class, 'checkDeleteAccountStatus'])->name('profile.delete-account.check-status');
    Route::post('/profile/delete-account/send-code', [ProfileController::class, 'sendDeleteAccountCode'])->name('profile.delete-account.send-code');
    Route::post('/profile/delete-account/submit', [ProfileController::class, 'submitDeleteAccount'])->name('profile.delete-account.submit');
    Route::post('/profile/delete-account/cancel', [ProfileController::class, 'cancelDeleteAccount'])->name('profile.delete-account.cancel');

    // Toast demo route
    Route::get('/toast-demo', function () {
        return Inertia::render('ToastDemo');
    })->name('toast.demo');

    // Temporary route to view EveryPaySuccess page
    Route::get('/temp-everypay-success', function () {
        // Mock payment data for testing
        $mockPayment = (object) [
            'type' => 'transaction_payment',
            'amount' => '150.00',
            'reference' => 'longtext string here with 100 characters',
            'created_at' => now(),
            'transaction' => (object) [
                'reference_code' => 'longtext string here with 100 characters',
                'product_title' => 'Test Product'
            ]
        ];

        return Inertia::render('Wallet/EveryPaySuccess', [
            'payment' => $mockPayment
        ]);
    })->name('temp.everypay.success');

    // Verification routes
    Route::get('/user-level', [UserVerificationController::class, 'showUserLevel'])
        ->name('user.level');
    Route::post('/verification/phone', [UserVerificationController::class, 'updatePhoneNumber'])
        ->name('verification.phone');
    Route::post('/verification/phone/send-code', [UserVerificationController::class, 'sendPhoneVerificationCode'])
        ->name('verification.phone.send-code');
    Route::post('/verification/phone/verify', [UserVerificationController::class, 'verifyPhoneNumber'])
        ->name('verification.phone.verify');
    Route::post('/verification/company-phone/send-code', [UserVerificationController::class, 'sendCompanyPhoneVerificationCode'])
        ->name('verification.company-phone.send-code');
    Route::post('/verification/company-phone/verify', [UserVerificationController::class, 'verifyCompanyPhoneNumber'])
        ->name('verification.company-phone.verify');
    Route::post('/verification/address', [UserVerificationController::class, 'updateAddress'])
        ->name('verification.address');
    Route::post('/verification/passport', [UserVerificationController::class, 'submitPassportVerification'])
        ->name('verification.passport');
    Route::post('/verification/national-id', [UserVerificationController::class, 'submitNationalIdVerification'])
        ->name('verification.national-id');
    Route::post('/verification/driver-license', [UserVerificationController::class, 'submitDriverLicenseVerification'])
        ->name('verification.driver-license');
    Route::get('/verification/status', [UserVerificationController::class, 'getVerificationStatus'])
        ->name('verification.status');

    // Security routes
    Route::prefix('profile/security')->name('profile.security.')->group(function () {
        // Pages
        Route::get('/password', [SecurityController::class, 'showPassword'])->name('password');
        Route::get('/pin-code', [SecurityController::class, 'showPinCode'])->name('pin-code');
        Route::get('/forgot-pin', [SecurityController::class, 'showForgotPin'])->name('forgot-pin');

        // API endpoints
        Route::post('/update-password', [SecurityController::class, 'updatePassword'])
            ->name('update-password');
//        Route::post('/enable-2fa', [SecurityController::class, 'enable2FA'])
//            ->name('enable-2fa');
//        Route::post('/verify-2fa', [SecurityController::class, 'verify2FA'])
//            ->name('verify-2fa');
//        Route::post('/disable-2fa', [SecurityController::class, 'disable2FA'])
//            ->name('disable-2fa');
        Route::post('/set-pin', [SecurityController::class, 'setPin'])
            ->name('set-pin');
        Route::post('/validate-pin', [SecurityController::class, 'validatePin'])
            ->name('validate-pin');
        Route::post('/forgot-pin-ticket', [SecurityController::class, 'createForgotPinTicket'])
            ->name('forgot-pin-ticket');

        Route::post('/setup-google-2fa', [GoogleTwoFactorController::class, 'setup'])
            ->name('setup-google-2fa');
        Route::post('/verify-google-2fa', [GoogleTwoFactorController::class, 'verify'])
            ->name('verify-google-2fa');
        Route::post('/disable-google-2fa', [GoogleTwoFactorController::class, 'disable'])
            ->name('disable-google-2fa');

    });

    // Support routes
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('support.show');
    Route::put('/support/{ticket}', [SupportController::class, 'update'])->name('support.update');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->name('support.reply');

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/api/notifications', [NotificationController::class, 'getNotifications'])->name('api.notifications.index');
    Route::post('/api/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('api.notifications.mark-read');
    Route::post('/api/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.mark-all-read');
    Route::post('/api/notifications/action', [NotificationController::class, 'handleAction'])->name('api.notifications.action');
    Route::get('/api/notifications/transaction-details', [NotificationController::class, 'getTransactionDetails'])->name('api.notifications.transaction-details');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('api.notifications.unread-count');

    // Transaction Actions from Chat
    Route::post('/transaction/{referenceCode}/ship', [TransactionController::class, 'ship'])->name('transaction.ship');
    Route::post('/transaction/{referenceCode}/confirm-delivery', [TransactionController::class, 'confirmDelivery'])->name('transaction.confirm-delivery');
    Route::post('/profile/invite', [InvitationController::class, 'store'])->name('profile.invite');
});



Route::middleware('guest')->group(function () {
    // Signup routes are defined in auth.php
    // Remove duplicate routes to avoid conflicts
});

Route::get('/invite/{token}', [InvitationController::class, 'accept'])->name('invitation.accept');

// Admin-only route for serving private verification files
Route::get('/verification-files/{filename}', [\App\Http\Controllers\AdminVerificationFileController::class, 'serve'])
    ->name('admin.verification-files')
    ->middleware(['auth', 'admin'])
    ->where('filename', '.*');

// Admin route for downloading all user verification files as zip
Route::get('/admin/verification-files/download-all', [\App\Http\Controllers\Admin\UserVerificationController::class, 'downloadAllFiles'])
    ->name('admin.verification-files.download-all')
    ->middleware(['auth', 'admin']);

// Admin file manager routes with rate limiting
Route::prefix('admin/file-manager')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\FileManagerController::class, 'index'])
        ->name('admin.file-manager.index');
    Route::get('/contents', [\App\Http\Controllers\Admin\FileManagerController::class, 'getContents'])
        ->name('admin.file-manager.contents')
        ->middleware('throttle:60,1'); // 60 requests per minute
    Route::post('/directory', [\App\Http\Controllers\Admin\FileManagerController::class, 'createDirectory'])
        ->name('admin.file-manager.create-directory')
        ->middleware('throttle:10,1'); // 10 directory creations per minute
    Route::post('/upload', [\App\Http\Controllers\Admin\FileManagerController::class, 'uploadFile'])
        ->name('admin.file-manager.upload')
        ->middleware('throttle:20,1'); // 20 uploads per minute
    Route::delete('/delete', [\App\Http\Controllers\Admin\FileManagerController::class, 'delete'])
        ->name('admin.file-manager.delete')
        ->middleware('throttle:30,1'); // 30 deletions per minute
    Route::get('/download', [\App\Http\Controllers\Admin\FileManagerController::class, 'download'])
        ->name('admin.file-manager.download')
        ->middleware('throttle:100,1'); // 100 downloads per minute
    Route::get('/preview', [\App\Http\Controllers\Admin\FileManagerController::class, 'preview'])
        ->name('admin.file-manager.preview')
        ->middleware('throttle:100,1'); // 100 previews per minute
    Route::get('/stats', [\App\Http\Controllers\Admin\FileManagerController::class, 'getStats'])
        ->name('admin.file-manager.stats')
        ->middleware('throttle:30,1'); // 30 stats requests per minute
});

// Quick access route for file manager
Route::get('/admin/files', function() {
    return redirect()->route('admin.file-manager.index');
})->middleware(['auth', 'admin'])->name('admin.files');

Route::prefix('admin/user-documents')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\UserDocumentsController::class, 'index'])
        ->name('admin.user-documents.index');
    Route::get('/list', [\App\Http\Controllers\Admin\UserDocumentsController::class, 'getDocuments'])
        ->name('admin.user-documents.list')
        ->middleware('throttle:60,1');
    Route::delete('/bulk-delete', [\App\Http\Controllers\Admin\UserDocumentsController::class, 'bulkDelete'])
        ->name('admin.user-documents.bulk-delete')
        ->middleware('throttle:30,1');
});

// Simple file serving route for admin panel
Route::get('/admin-files/{filename}', function ($filename) {
    // Decode the filename in case it's URL encoded
    $filename = urldecode($filename);

    $path = storage_path('app/private/' . $filename);

    if (!file_exists($path)) {
        abort(404, 'File not found: ' . $filename);
    }

    // Determine content type based on file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $contentType = match ($extension) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'mp4' => 'video/mp4',
        'mov' => 'video/quicktime',
        'avi' => 'video/x-msvideo',
        'webm' => 'video/webm',
        default => 'application/octet-stream',
    };

    return response()->file($path, [
        'Content-Type' => $contentType,
        'Content-Disposition' => 'inline; filename="' . basename($filename) . '"'
    ]);
})->where('filename', '.*')->name('admin.files.serve')->middleware('admin');



// Route::get('/offline', function () {
//     return Inertia::render('Offline');
// });

Route::get('/admin/files/preview', [PrivateFileController::class, 'show'])
    ->middleware(['auth', 'admin'])
    ->name('admin.files.preview');

Route::get('/landing/transaction/create', [TransactionController::class, 'createFromLanding'])
    ->name('landing.transaction.store');

Route::post('/contactus-message/send', [ContactController::class, 'send'])
    ->name('contactus.message.send')->middleware('throttle:3,1');

require __DIR__.'/auth.php';

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
