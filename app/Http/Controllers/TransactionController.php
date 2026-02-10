<?php

namespace App\Http\Controllers;

use App\Mail\TransactionInvoiceMail;
use App\Mail\TransactionNotificationMail;
use App\Mail\TransactionReceiptMail;
use App\Models\Address;
use App\Models\Category;
use App\Models\EveryPayPayment;
use App\Models\Notification;
use App\Models\ShippingCompany;
use App\Models\TransactionInvoice;
use App\Models\TransactionReceipt;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\CommissionService;
use App\Services\EveryPayService;
use App\Services\TransactionHistoryService;
use App\ServiceTransactionStatus;
use App\Traits\MessageHelper;
use App\Traits\NotificationService;
use App\TransactionDeadlineService;
use App\TransactionStatus;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class TransactionController extends Controller
{
    use MessageHelper, NotificationService;

    public function index()
    {
        $user = Auth::user();

        // Get transactions where user is either buyer or seller
        $transactions = \App\Models\Transaction::with([
            'product.category',
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'creator.phoneVerification',
            'shippingCompany',
            'shippingPackageSize',
            'shipping',
            'deliveryDetails.shippingCompany',
            'parcelMachine',
            'buyerCountry',
            'dispute',
        ])
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($transaction) use ($user) {
                return $this->formatTransactionForFrontend($transaction, $user);
            });

        return Inertia::render('Transaction/Index', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'transactions' => $transactions,
            'totalCount' => $transactions->count(),
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        $categories = Category::all();

        $countries = \App\Models\Country::active()->get()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
                'flag_path' => $country->flag_path,
            ];
        });

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'username' => '@' . $user->username,
            'avatar' => $user->avatar,
            'verified' => $user->verified,
        ];

        return Inertia::render('Transaction/Create', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'categories' => $categories,
            'countries' => $countries,
            'user' => $userData,
            'form_data' => session('form_data', []),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            // Check if user can create a new transaction (including transaction limit check)
            if (!$user->canCreateNewTransaction()) {
                $requirements = $user->getTransactionCreationRequirements();

                if (in_array('transaction_limit_reached', $requirements['missing_requirements'])) {
                    $maxTransactions = $requirements['max_open_transactions'];
                    $currentCount = $requirements['current_open_transactions'];

                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'transactionLimitReached', ['maxTransactions' => $maxTransactions, 'currentCount' => $currentCount], 403, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'transactionLimitReached', ['maxTransactions' => $maxTransactions, 'currentCount' => $currentCount]),
                    ]);
                }

                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'notEligibleToCreateTransactions', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'notEligibleToCreateTransactions'),
                ]);
            }

            // Check if user can create transaction
            if (!$user->canCreateTransaction()) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'notEligibleToCreateTransactions', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'notEligibleToCreateTransactions'),
                ]);
            }

            // Handle FormData requests (when files are present)
            if ($request->hasFile('files') && $request->has('product')) {
                // Parse JSON data from FormData
                $productData = $request->has('product') ? json_decode($request->input('product'), true) : $request->input('product', []);
                $partiesData = $request->has('parties') ? json_decode($request->input('parties'), true) : $request->input('parties', []);
                $deliveryData = $request->has('delivery') ? json_decode($request->input('delivery'), true) : $request->input('delivery', []);
                $serviceData = $request->has('service') ? json_decode($request->input('service'), true) : $request->input('service', []);

                // Merge data back into request for validation
                $request->merge([
                    'product' => $productData,
                    'parties' => $partiesData,
                    'delivery' => $deliveryData,
                    'service' => $serviceData,
                ]);
            }

            // Determine transaction type from request
            $transactionType = $request->input('product.transactionType', 'product');

            // Base validation rules
            $validationRules = [
                'product.transactionType' => 'required|in:product,service',
                'product.categoryId' => 'required|exists:categories,id',
                'product.title' => 'required|string|max:255',
                'product.price' => 'required|numeric|min:0.01',
                'parties.role' => 'required|in:buyer,seller',
                'parties.isPublic' => 'required|boolean',
                'parties.buyer.id' => 'nullable|exists:users,id',
                'parties.buyer.email' => 'nullable|email', // For external user invites
                'parties.seller.id' => 'nullable|exists:users,id',
                'parties.seller.email' => 'nullable|email', // For external user invites
                'delivery.paymentDeadline' => 'required|string', // Required for both transaction types
                'files.*' => 'nullable|file|max:5120', // 5MB max per file
            ];

            // Add product-specific validation rules
            if ($transactionType === 'product') {
                $validationRules = array_merge($validationRules, [
                    'product.condition' => 'required|in:new,used',
                    'product.productLink' => 'nullable|url',
                    // Address can be either a string or an object with address details
                    'delivery.address' => 'nullable', // Made optional for public transactions created by sellers
                    'delivery.address.id' => 'nullable|exists:addresses,id',
                    'delivery.address.title' => 'nullable|string',
                    'delivery.address.recipient' => 'nullable|string',
                    'delivery.address.phone' => 'nullable|string',
                    'delivery.address.street_line' => 'nullable|string',
                    'delivery.address.city' => 'nullable|string',
                    'delivery.address.state' => 'nullable|string',
                    'delivery.address.zip' => 'nullable|string',
                    'delivery.address.country' => [
                        'nullable',
                        function ($attribute, $value, $fail) {
                            // Accept both string (country name) and numeric (country ID)
                            if ($value) {
                                // If it's numeric, check if it's a valid country ID
                                if (is_numeric($value)) {
                                    if (!\App\Models\Country::where('id', $value)->where('is_active', true)->exists()) {
                                        $fail('The selected country is not available for delivery.');
                                    }
                                } elseif (is_string($value)) {
                                    // If it's a string, check if it's a valid country name
                                    if (!\App\Models\Country::where('name', $value)->where('is_active', true)->exists()) {
                                        // If not found by name, it might be an ID that was sent as string
                                        if (!\App\Models\Country::where('id', $value)->where('is_active', true)->exists()) {
                                            $fail('The selected country is not available for delivery.');
                                        }
                                    }
                                }
                            }
                        },
                    ],
                    'delivery.buyerCountry' => [
                        function ($attribute, $value, $fail) use ($request) {
                            $isPublic = $request->input('parties.isPublic', false);
                            $transactionType = $request->input('product.transactionType', 'product');
                            $shippingTBD = $request->input('delivery.shipping.shippingTBD', false);

                            // Allow null for public product transactions with TBD shipping
                            if ($isPublic && $transactionType === 'product' && $shippingTBD) {
                                // Country can be null when TBD is selected
                                if ($value !== null && !\App\Models\Country::where('id', $value)->exists()) {
                                    $fail('The selected country is invalid.');
                                }
                            } else {
                                // Required for all other cases
                                if (!$value) {
                                    $fail('The buyer country is required.');
                                } elseif (!\App\Models\Country::where('id', $value)->exists()) {
                                    $fail('The selected country is invalid.');
                                }
                            }
                        },
                    ],
                    'delivery.shipping.provider.id' => [
                        function ($attribute, $value, $fail) use ($request) {
                            $isPublic = $request->input('parties.isPublic', false);
                            $transactionType = $request->input('product.transactionType', 'product');

                            // Allow null for public product transactions (TBD shipping)
                            if ($isPublic && $transactionType === 'product') {
                                if ($value !== null && !\App\Models\ShippingCompany::where('id', $value)->exists()) {
                                    $fail('The selected shipping company is invalid.');
                                }
                            } else {
                                // Required for all other cases
                                if (!$value) {
                                    $fail('The shipping company is required.');
                                } elseif (!\App\Models\ShippingCompany::where('id', $value)->exists()) {
                                    $fail('The selected shipping company is invalid.');
                                }
                            }
                        },
                    ],
                    'delivery.shipping.packageSize.id' => 'nullable|exists:shipping_package_sizes,id',
                    'delivery.shipping.payer' => 'required|in:buyer,seller',
                    'delivery.shipping.timeToPost' => 'required|string',
                    'delivery.shipping.manualCost' => [
                        function ($attribute, $value, $fail) use ($request) {
                            $isPublic = $request->input('parties.isPublic', false);
                            $providerId = $request->input('delivery.shipping.provider.id');

                            // Skip validation if TBD (no provider selected for public transaction)
                            if ($isPublic && !$providerId) {
                                return;
                            }

                            // If provider is set, validate the cost
                            if ($providerId) {
                                $provider = \App\Models\ShippingCompany::find($providerId);
                                if ($provider && $provider->shipping_fee_required) {
                                    if ($value === null || $value === '') {
                                        $fail('The shipping cost is required.');
                                    } elseif ($value < 0) {
                                        $fail('The shipping cost must be at least 0.');
                                    }
                                } elseif ($value !== null && $value < 0) {
                                    $fail('The shipping cost must be at least 0.');
                                }
                            }
                        },
                    ],
                    'delivery.parcelMachine.id' => 'nullable|exists:parcel_machines,id',
                    'delivery.timeToConfirm' => 'nullable|string', // Made optional for public transactions
                    'delivery.timeToJoin' => 'nullable|string', // For public transactions
                    'delivery.description' => 'nullable|string',
                ]);
            } else {
                // Service-specific validation rules
                $validationRules = array_merge($validationRules, [
                    'service.startDate' => 'required|date|after_or_equal:today',
                    'service.deadline' => 'required|date|after:service.startDate',
                    'service.description' => 'required|string|min:10', // Required for services
                ]);
            }

            // Validate the incoming request
            $validated = $request->validate($validationRules);

            // Custom validation for product transactions
            if ($transactionType === 'product') {
                // timeToConfirm is required for non-public product transactions
                if (!$validated['parties']['isPublic'] && empty($validated['delivery']['timeToConfirm'])) {
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'timeToConfirmRequired', [], 422, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'timeToConfirmRequired'),
                    ]);
                }

                // timeToJoin is required for public product transactions
                if ($validated['parties']['isPublic'] && empty($validated['delivery']['timeToJoin'])) {
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'timeToJoinRequired', [], 422, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'timeToJoinRequired'),
                    ]);
                }

                // Check if shipping company requires address
                $shippingProvider = null;
                $providerId = $validated['delivery']['shipping']['provider']['id'] ?? null;
                if ($providerId) {
                    $shippingProvider = \App\Models\ShippingCompany::find($providerId);
                }

                $hasParcelMachine = !empty($validated['delivery']['parcelMachine']['id']);

                // Skip address and cost validation if TBD (no provider selected)
                if ($shippingProvider) {
                    // Address is required only if shipping company requires address AND no parcel machine is selected
                    // Allow seller to proceed without address (will be collected when buyer confirms transaction)
                    $addressRequired = ($shippingProvider->requires_address && !$hasParcelMachine);
                    $isSellerCreating = $validated['parties']['role'] === 'seller';

                    if ($addressRequired && empty($validated['delivery']['address']) && !$isSellerCreating) {
                        if ($request->expectsJson()) {
                            return $this->jsonMessage(Auth::user(), 'deliveryAddressRequired', [], 422, false);
                        }

                        return back()->withErrors([
                            'general' => $this->getMessage(Auth::user(), 'deliveryAddressRequired'),
                        ]);
                    }

                    // Check if shipping cost is required based on shipping company settings
                    if ($shippingProvider->shipping_fee_required && empty($validated['delivery']['shipping']['manualCost'])) {
                        if ($request->expectsJson()) {
                            return $this->jsonMessage(Auth::user(), 'shippingCostRequired', [], 422, false);
                        }

                        return back()->withErrors([
                            'general' => $this->getMessage(Auth::user(), 'shippingCostRequired'),
                        ]);
                    }

                    // Set default shipping cost to 0 if not required and not provided
                    if (!$shippingProvider->shipping_fee_required && empty($validated['delivery']['shipping']['manualCost'])) {
                        $validated['delivery']['shipping']['manualCost'] = 0;
                    }
                } else {
                    // TBD shipping - set default cost to 0
                    $validated['delivery']['shipping']['manualCost'] = 0;
                }
            }

            // Payment deadline is required for both buyer and seller
            if (empty($validated['delivery']['paymentDeadline'])) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'paymentDeadlineRequired', [], 422, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'paymentDeadlineRequired'),
                ]);
            }

            // Check transaction amount limits
            $transactionAmount = (float)$validated['product']['price'];
            if (!$user->canCreateTransactionWithAmount($transactionAmount)) {
                $maxAmount = $user->getMaxTransactionAmount();
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'transactionAmountExceedsLimit', ['maxAmount' => $maxAmount], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionAmountExceedsLimit', ['maxAmount' => $maxAmount]),
                ]);
            }

            // Determine buyer and seller based on role
            $buyerId = null;
            $sellerId = null;
            $invitedBuyerEmail = null;
            $invitedSellerEmail = null;

            if ($validated['parties']['role'] === 'buyer') {
                $buyerId = $user->id;
                $sellerId = $validated['parties']['seller']['id'] ?? null;
                if (!$sellerId) {
                    $invitedSellerEmail = $validated['parties']['seller']['email'] ?? null;
                }
            } else {
                $sellerId = $user->id;
                $buyerId = $validated['parties']['buyer']['id'] ?? null;
                if (!$buyerId) {
                    $invitedBuyerEmail = $validated['parties']['buyer']['email'] ?? null;
                }
            }

            // Handle file uploads
            $uploadedFiles = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('transaction-files', 'hetzner');
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ];
                }
            }

            // Create product/service record first (without transaction_id)
            $productData = [
                'category_id' => $validated['product']['categoryId'],
                'title' => $validated['product']['title'],
                'price' => $validated['product']['price'],
                'is_active' => true,
            ];

            // Add transaction type specific fields
            if ($transactionType === 'product') {
                $productData['condition'] = $validated['product']['condition'];
                $productData['link'] = $validated['product']['productLink'] ?? null;
                $productData['description'] = $validated['delivery']['description'] ?? null;
            } else {
                // For services, use the service description
                $productData['condition'] = 'new'; // Default for services
                $productData['link'] = null; // Services don't have product links
                $productData['description'] = $validated['service']['description'] ?? null;
            }

            $product = \App\Models\Product::create($productData);

            // Convert time strings to hours - different logic for product vs service
            $timeToPostHours = null;
            $timeToConfirmHours = null;

            if ($transactionType === 'product') {
                $timeToPostHours = $this->convertTimeToHours($validated['delivery']['shipping']['timeToPost']);

                // For public transactions, use timeToJoin for confirmation deadline
                if ($validated['parties']['isPublic']) {
                    $timeToConfirmHours = $this->convertTimeToHours($validated['delivery']['timeToJoin']);
                    Log::info('Using user-provided time to join for public transaction: ' . $validated['delivery']['timeToJoin']);
                } else {
                    $timeToConfirmHours = $this->convertTimeToHours($validated['delivery']['timeToConfirm']);
                }
            } else {
                // For services, we don't use shipping times but we do use confirmation time
                $timeToPostHours = 0; // Not applicable for services
                $timeToConfirmHours = 168; // Default 1 week for service confirmation
            }

            // Convert payment deadline to hours (required for both buyer and seller)
            $paymentDeadlineHours = $this->convertTimeToHours($validated['delivery']['paymentDeadline']);

            // Process address - only for product transactions
            $deliveryAddress = ($transactionType === 'product') ? ($validated['delivery']['address'] ?? null) : null;
            $addressData = null;
            $formattedAddress = '';

            if ($deliveryAddress === null || $transactionType === 'service') {
                // No address provided (public transaction created by seller)
                $formattedAddress = '';
                Log::info('No delivery address provided for public transaction created by seller');
            } elseif (is_array($deliveryAddress) && isset($deliveryAddress['id'])) {
                // If it's an address object with ID, get the address from database
                $address = \App\Models\Address::with('country')->find($deliveryAddress['id']);
                if ($address) {
                    $addressData = [
                        'recipient_name' => $address->recipient,
                        'recipient_phone' => $address->phone,
                        'address_title' => $address->title,
                        'street_line' => $address->street_line,
                        'city' => $address->city,
                        'state' => $address->state,
                        'zip_code' => $address->zip,
                        'country' => $address->country ? $address->country->name : '',
                    ];
                    $formattedAddress = implode(', ', array_filter([
                        $address->street_line,
                        $address->city,
                        $address->state,
                        $address->zip,
                        $address->country ? $address->country->name : '',
                    ]));
                } else {
                    $formattedAddress = 'Address not found';
                }
            } elseif (is_array($deliveryAddress)) {
                // If it's an address object without ID, format it
                // Resolve country name from ID if country is numeric
                $countryName = $deliveryAddress['country'] ?? '';
                if (is_numeric($countryName)) {
                    $country = \App\Models\Country::find($countryName);
                    $countryName = $country ? $country->name : '';
                } elseif (is_string($countryName) && is_numeric($countryName)) {
                    // Handle case where country ID is sent as string
                    $country = \App\Models\Country::find((int)$countryName);
                    $countryName = $country ? $country->name : '';
                }

                $addressData = [
                    'recipient_name' => $deliveryAddress['recipient'] ?? '',
                    'recipient_phone' => $deliveryAddress['phone'] ?? '',
                    'address_title' => $deliveryAddress['title'] ?? '',
                    'street_line' => $deliveryAddress['street_line'] ?? '',
                    'city' => $deliveryAddress['city'] ?? '',
                    'state' => $deliveryAddress['state'] ?? '',
                    'zip_code' => $deliveryAddress['zip'] ?? '',
                    'country' => $countryName,
                ];
                $formattedAddress = implode(', ', array_filter([
                    $deliveryAddress['street_line'] ?? '',
                    $deliveryAddress['city'] ?? '',
                    $deliveryAddress['state'] ?? '',
                    $deliveryAddress['zip'] ?? '',
                    $countryName,
                ]));
            } else {
                // If it's already a string
                $formattedAddress = $deliveryAddress;
            }

            // Set confirmation deadline
            $confirmationDeadline = now()->addHours($timeToConfirmHours);

            // Set payment deadline (only for seller-created transactions)
            $paymentDeadline = null;
            if ($paymentDeadlineHours) {
                $paymentDeadline = now()->addHours($paymentDeadlineHours);
            }

            // Get discount percentages for users
            $discountPercentages = CommissionService::getDiscountPercentagesForUsers($buyerId, $sellerId);

            // Create transaction with service-specific fields
            $transactionData = [
                'buyer_id' => $buyerId,
                'seller_id' => $sellerId,
                'created_by_user_id' => $user->id,
                'product_id' => $product->id,
                'type' => $validated['parties']['isPublic'] ? 'public' : 'private',
                'transaction_type' => $transactionType,
                'status' => $buyerId && $sellerId ? \App\TransactionStatus::WAITING_CONFIRMATION->value : \App\TransactionStatus::PENDING->value,
                'delivery_address' => $formattedAddress,
                'offer_deadline' => $timeToConfirmHours,
                'confirmation_deadline' => $confirmationDeadline,
                'payment_deadline' => $paymentDeadline,
                'buyer_discount_percent' => $discountPercentages['buyer'],
                'seller_discount_percent' => $discountPercentages['seller'],
            ];

            // Add product-specific fields
            if ($transactionType === 'product') {
                $transactionData['shipping_company_id'] = $providerId; // Can be null for TBD shipping
                $transactionData['shipping_package_size_id'] = $validated['delivery']['shipping']['packageSize']['id'] ?? null;
                $transactionData['shipping_cost_on'] = $validated['delivery']['shipping']['payer'];
                $transactionData['shipping_time'] = $timeToPostHours;
                $transactionData['buyer_country_id'] = $validated['delivery']['buyerCountry'] ?? null;
                $transactionData['manual_shipping_cost'] = $validated['delivery']['shipping']['manualCost'];
                $transactionData['parcel_machine_id'] = $validated['delivery']['parcelMachine']['id'] ?? null;
            } else {
                // Add service-specific fields (no shipping fields needed for services)
                $transactionData['service_start_date'] = $validated['service']['startDate'];
                $transactionData['service_deadline'] = $validated['service']['deadline'];
                $transactionData['service_details'] = $validated['service']['description'];
                // Don't set shipping fields for service transactions - they will be null by default
            }

            $transaction = \App\Models\Transaction::create($transactionData);

            // Create deadlines using the new service
            $deadlineData = [];

            // Add confirmation deadline
            if ($validated['parties']['isPublic']) {
                if ($transactionType === 'product') {
                    $deadlineData['confirmation'] = $validated['delivery']['timeToJoin']; // For public product transactions
                } else {
                    $deadlineData['confirmation'] = '168h'; // Default 1 week for public service transactions
                }
            } else {
                if ($transactionType === 'product') {
                    $deadlineData['confirmation'] = $validated['delivery']['timeToConfirm'];
                } else {
                    $deadlineData['confirmation'] = '168h'; // Default 1 week for services
                }
            }

            // Add payment deadline (required for both transaction types)
            $deadlineData['payment'] = $validated['delivery']['paymentDeadline'];

            // Add type-specific deadlines
            if ($transactionType === 'product') {
                // Add shipping deadline for products
                $deadlineData['shipping'] = $validated['delivery']['shipping']['timeToPost'];
            } else {
                // Add service deadline for services (calculated from start date to deadline)
                $startDate = \Carbon\Carbon::parse($validated['service']['startDate']);
                $endDate = \Carbon\Carbon::parse($validated['service']['deadline']);
                $serviceDurationHours = $startDate->diffInHours($endDate);
                $deadlineData['service'] = $serviceDurationHours . 'h';
            }

            // Create all deadlines
            \App\TransactionDeadlineService::createDeadlines($transaction, $deadlineData);

            // Auto-confirm for the creator
            if ($validated['parties']['role'] === 'buyer') {
                $transaction->buyer_confirmed_at = now();
            } else {
                $transaction->seller_confirmed_at = now();
            }
            $transaction->save();

            // If we have invited emails for buyer or seller, send invite emails
            try {
                if ($invitedBuyerEmail) {
                    $inviteUrl = route('register', ['email' => $invitedBuyerEmail]);
                    \Mail::to($invitedBuyerEmail)->send(new \App\Mail\TransactionInviteMail($transaction, $invitedBuyerEmail, $inviteUrl));
                }
                if ($invitedSellerEmail) {
                    $inviteUrl = route('register', ['email' => $invitedSellerEmail]);
                    \Mail::to($invitedSellerEmail)->send(new \App\Mail\TransactionInviteMail($transaction, $invitedSellerEmail, $inviteUrl));
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed sending transaction invite email', [
                    'transaction_id' => $transaction->id,
                    'buyer_email' => $invitedBuyerEmail,
                    'seller_email' => $invitedSellerEmail,
                    'error' => $e->getMessage(),
                ]);
            }

            // Record transaction creation in history
            TransactionHistoryService::recordCreated($transaction, $user, $request);

            // Create delivery details if we have address data (product transactions only)
            if ($addressData && $transactionType === 'product') {
                \App\Models\TransactionDeliveryDetails::create([
                    'transaction_id' => $transaction->id,
                    'recipient_name' => $addressData['recipient_name'],
                    'recipient_phone' => $addressData['recipient_phone'],
                    'address_title' => $addressData['address_title'],
                    'street_line' => $addressData['street_line'],
                    'city' => $addressData['city'],
                    'state' => $addressData['state'],
                    'zip_code' => $addressData['zip_code'],
                    'country' => $addressData['country'],
                    'shipping_company_id' => $validated['delivery']['shipping']['provider']['id'],
                    'shipping_cost_on' => $validated['delivery']['shipping']['payer'],
                    'shipping_time_hours' => $timeToPostHours,
                ]);
            }

            // Update product with transaction_id to establish bidirectional relationship
            $product->update(['transaction_id' => $transaction->id]);

            // Store uploaded files metadata (you might want to create a separate files table)
            if (!empty($uploadedFiles)) {
                // For now, store in product description or create a separate table
                $currentDescription = $product->description ?? '';
                $product->update([
                    'description' => $currentDescription . "\n\nFiles: " . json_encode($uploadedFiles),
                ]);
            }

            // Create notifications and send emails for the other party (only for private transactions)
            if ($transaction->type === 'private') {
                // Determine the other party and their role
                $otherParty = null;
                $otherPartyRole = null;
                $notificationType = null;
                $currentUserRole = null;

                if ($buyerId && $buyerId !== $user->id) {
                    $otherParty = User::find($buyerId);
                    $otherPartyRole = 'buyer';
                    $currentUserRole = 'seller';
                    $notificationType = 'sell_request';
                } elseif ($sellerId && $sellerId !== $user->id) {
                    $otherParty = User::find($sellerId);
                    $otherPartyRole = 'seller';
                    $currentUserRole = 'buyer';
                    $notificationType = 'buy_request';
                }

                if ($otherParty) {
                    // Create in-app notification based on who is creating the transaction
                    if ($currentUserRole === 'buyer') {
                        // Buyer is creating transaction - send buy request to seller
                        // Message: "Buyer (name) wants to buy (product) from you"
                        $this->createBuyRequestNotification($otherParty, $transaction, $transaction->confirmation_deadline);
                    } else {
                        // Seller is creating transaction - send sell request to buyer
                        // Message: "Seller (name) wants to sell (product) to you"
                        $this->createSellRequestNotification($otherParty, $transaction, $transaction->confirmation_deadline);
                    }

                    // Send email notification
                    try {
                        Mail::to($otherParty->email)->send(new TransactionNotificationMail(
                            $transaction,
                            $otherParty,
                            $user,
                            $notificationType
                        ));
                    } catch (\Exception $e) {
                        Log::error('Failed to send transaction notification email', [
                            'other_party_id' => $otherParty->id,
                            'other_party_role' => $otherPartyRole,
                            'transaction_id' => $transaction->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }

            // Return success response
            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'transactionCreated'),
                'id' => $transaction->id,
                'buyerName' => $buyerId ? \App\Models\User::find($buyerId)->name() : 'Public',
                'timeToConfirm' => $timeToConfirmHours . 'h',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->jsonValidationMessage(Auth::user(), 'validationFailed', $e->errors());
        } catch (\Exception $e) {
            Log::error('Transaction creation failed: ' . $e->getMessage() . ' ' . $e->getTraceAsString());

            return $this->jsonMessage(Auth::user(), 'errorOccurred', [], 500, false);
        }
    }

    /**
     * Convert time string to hours
     */
    private function convertTimeToHours($timeString)
    {
        if (str_contains($timeString, 'h')) {
            return (int)str_replace('h', '', $timeString);
        } elseif (str_contains($timeString, 'd')) {
            return (int)str_replace('d', '', $timeString) * 24;
        }

        return 24; // Default to 24 hours
    }

    /**
     * Show transaction by short code (redirects to full transaction page)
     */
    public function showByShortCode($shortCode)
    {
        $transaction = \App\Models\Transaction::where('short_code', $shortCode)->firstOrFail();
        
        return redirect()->route('transaction.show', $transaction->reference_code);
    }

    public function show($referenceCode, Request $request)
    {
        $user = Auth::user();

        // Get the active tab from the request, default based on transaction type
        $activeTab = $request->input('tab', null);

        // Fetch the transaction from the database with all necessary relationships
        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'creator.phoneVerification',
            'buyerCountry',
            'shippingCompany',
            'shippingPackageSize',
            'shipping',
            'deliveryDetails.shippingCompany',
            'feedbacks.reviewSubject',
            'feedbacks.reviewer',
            'feedbacks.reviewedUser',
            'dispute',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Set default active tab based on transaction type if not provided
        if ($activeTab === null) {
            $activeTab = ($transaction->transaction_type === 'service' || $transaction->product->type === 'service') ? 'service' : 'product';
        }

        // Check if user is part of this transaction or if it's a public transaction they can potentially join
        $isPartOfTransaction = ($transaction->buyer_id === $user->id || $transaction->seller_id === $user->id);
        $canViewPublicTransaction = ($transaction->type === 'public' &&
            ($transaction->buyer_id === null || $transaction->seller_id === null));

        if (!$isPartOfTransaction && !$canViewPublicTransaction) {
            abort(403, 'Unauthorized access to transaction');
        }

        // Note: Verification checks are moved to the confirm/join methods
        // Users can view transaction details regardless of their verification status
        // The verification logic will be applied when they try to confirm/join the transaction

        // Format transaction for frontend using the existing method
        $formattedTransaction = $this->formatTransactionForFrontend($transaction, $user);

        // Add creator information that's needed for Details page
        $formattedTransaction['creator'] = $transaction->creator ? [
            'name' => $transaction->creator->name(),
            'phone' => $transaction->creator->phoneVerification?->phone_number ?? 'N/A',
            'avatar' => $transaction->creator->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->creator->id % 10),
            'isMe' => $transaction->created_by_user_id === $user->id,
        ] : [
            'name' => 'N/A',
            'phone' => 'N/A',
            'avatar' => 'https://i.pravatar.cc/150?img=0',
            'isMe' => false,
        ];

        // Add additional data needed for the Details page
        $formattedTransaction['description'] = $transaction->product->description ?? 'No description provided.';

        // Calculate payment breakdown for fees
        $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $user);
        $formattedTransaction['fees'] = [
            'productPrice' => number_format($paymentBreakdown['productPrice'], 2),
            'shippingCost' => number_format($paymentBreakdown['shippingCost'], 2),
            'platformFee' => number_format($paymentBreakdown['buyerCommission'], 2),
            'total' => number_format($paymentBreakdown['total'], 2),
        ];

        // Add delivery information
        if ($transaction->deliveryDetails) {
            $formattedTransaction['delivery'] = [
                'address' => $transaction->deliveryDetails->formatted_address ?? $transaction->delivery_address,
                'shipping' => [
                    'payer' => $transaction->shipping_cost_on,
                    'timeToPost' => $this->formatTimeFromHours($transaction->shipping_time),
                    'provider' => $transaction->shippingCompany?->name ?? 'N/A',
                    'cost' => number_format($transaction->shipping_cost, 2),
                    'packageSize' => $transaction->shippingPackageSize ? [
                        'id' => $transaction->shippingPackageSize->id,
                        'name' => $transaction->shippingPackageSize->name,
                        'dimensions' => $transaction->shippingPackageSize->dimensions,
                        'price' => $transaction->shippingPackageSize->price,
                    ] : null,
                ],
                'timeToConfirm' => $this->formatTimeFromHours($transaction->offer_deadline),
            ];
        } else {
            // Fallback if no delivery details
            $formattedTransaction['delivery'] = [
                'address' => $transaction->delivery_address ?? 'No delivery address provided',
                'shipping' => [
                    'payer' => $transaction->shipping_cost_on ?? 'buyer',
                    'timeToPost' => $this->formatTimeFromHours($transaction->shipping_time ?? 24),
                    'provider' => $transaction->shippingCompany?->name ?? 'N/A',
                    'cost' => number_format($transaction->shipping_cost, 2),
                    'packageSize' => $transaction->shippingPackageSize ? [
                        'id' => $transaction->shippingPackageSize->id,
                        'name' => $transaction->shippingPackageSize->name,
                        'dimensions' => $transaction->shippingPackageSize->dimensions,
                        'price' => $transaction->shippingPackageSize->price,
                    ] : null,
                ],
                'timeToConfirm' => $this->formatTimeFromHours($transaction->offer_deadline ?? 24),
            ];
        }

        return Inertia::render('Transaction/Details', [
            'transaction' => $formattedTransaction,
            'activeTab' => $activeTab,
        ]);
    }

    public function edit($referenceCode)
    {
        $user = Auth::user();
        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'shippingCompany',
            'shippingPackageSize',
            'deliveryDetails.shippingCompany',
            'parcelMachine',
            'buyerCountry',
            'feedbacks.reviewSubject',
            'feedbacks.reviewer',
            'feedbacks.reviewedUser',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized access to transaction');
        }

        // Check if transaction is editable
        if ($transaction->transaction_type === 'service') {
            if (!in_array($transaction->status, [
                ServiceTransactionStatus::PENDING->value,
                ServiceTransactionStatus::WAITING_CONFIRMATION->value,
                ServiceTransactionStatus::ACCEPTED->value,
            ])) {
                return redirect()->route('transaction.index')->with('error', 'Transaction is not in an editable state');
            }
        } else {
            if (!in_array($transaction->status, [
                TransactionStatus::PENDING->value,
                TransactionStatus::WAITING_CONFIRMATION->value,
                TransactionStatus::ACCEPTED->value,
            ])) {
                return redirect()->route('transaction.index')->with('error', 'Transaction is not in an editable state');
            }
        }

        // Get all countries for shipping selection
        $countries = \App\Models\Country::select('id', 'name', 'country_code')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($country) {
                return [
                    'value' => $country->id,
                    'label' => $country->name,
                ];
            });

        $component = $transaction->transaction_type === 'service'
            ? 'Transaction/EditService'
            : 'Transaction/Edit';

        return Inertia::render($component, [
            'transaction' => $this->formatTransactionForFrontend($transaction, $user),
            'countries' => $countries,
        ]);
    }

    public function replicate($referenceCode)
    {
        $user = Auth::user();

        // Check if user can create a new transaction (including transaction limit check)
        if (!$user->canCreateNewTransaction()) {
            $requirements = $user->getTransactionCreationRequirements();

            if (in_array('transaction_limit_reached', $requirements['missing_requirements'])) {
                $maxTransactions = $requirements['max_open_transactions'];
                $currentCount = $requirements['current_open_transactions'];

                return redirect()->route('transaction.index')->with('error', "You have reached your maximum number of open transactions ({$maxTransactions}). You currently have {$currentCount} open transactions. Please complete existing transactions first.");
            }

            return redirect()->route('transaction.index')->with('error', 'You are not eligible to create transactions. Please complete your profile and verification requirements first.');
        }

        // Check if user can create transaction
        if (!$user->canCreateTransaction()) {
            return redirect()->route('transaction.index')->with('error', 'You are not eligible to create transactions. Please complete your profile and verification requirements first.');
        }

        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer',
            'seller',
            'shippingCompany',
            'shippingPackageSize',
            'deliveryDetails.shippingCompany',
            'buyerCountry',
            'deadlines',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized access to transaction');
        }

        // Get categories and countries data for the form
        $categories = Category::all();
        $countries = \App\Models\Country::active()->get()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
                'flag_path' => $country->flag_path,
            ];
        });

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'username' => '@' . $user->username,
            'avatar' => $user->avatar,
            'verified' => $user->verified,
        ];

        // Resolve buyer country id for replication
        $buyerCountryId = $transaction->buyer_country_id;
        if (!$buyerCountryId && $transaction->deliveryDetails && $transaction->deliveryDetails->country) {
            $matchedCountry = \App\Models\Country::where('name', $transaction->deliveryDetails->country)
                ->where('is_active', true)
                ->first();
            if ($matchedCountry) {
                $buyerCountryId = $matchedCountry->id;
            }
        }

        // Prepare form data based on the original transaction
        $formData = [
            'transactionType' => $transaction->transaction_type ?? 'product',
            'name' => $transaction->product->title,
            'price' => $transaction->product->price,
            'role' => $transaction->buyer_id === $user->id ? 'buyer' : 'seller',
            'categoryId' => $transaction->product->category_id,
            'categoryName' => $transaction->product->category->name,
            'isPublic' => $transaction->type === 'public',
            'otherParty' => null,
            'paymentDeadline' => $transaction->payment_deadline ? $transaction->payment_deadline->format('Y-m-d H:i:s') : null,
        ];

        // Add product-specific fields only for product transactions
        if ($transaction->transaction_type === 'product') {
            $formData['productLink'] = $transaction->product->link;
            $formData['condition'] = $transaction->product->condition;
            $formData['description'] = $transaction->product->description;
            $formData['deliveryAddress'] = null;
            $formData['shippingPayer'] = $transaction->shipping_cost_on ?? 'buyer';
            $formData['timeToPost'] = $transaction->shipping_time ? $this->formatTimeFromHours($transaction->shipping_time) : '2h';
            $formData['manualShippingCost'] = $transaction->manual_shipping_cost ?? 0;
            
            // Check if this is a public transaction with TBD shipping (no shipping company)
            $isShippingTBD = $transaction->type === 'public' && !$transaction->shipping_company_id;
            
            if ($isShippingTBD) {
                // For TBD shipping, set provider to null and shippingTBD to true
                $formData['shippingProvider'] = null;
                $formData['shippingTBD'] = true;
            } else {
                // For transactions with shipping company, shippingTBD is false
                $formData['shippingTBD'] = false;
            }
            
            // For public transactions, use timeToJoin instead of timeToConfirm
            if ($transaction->type === 'public') {
                // Try to get the original timeToJoin from TransactionDeadline
                $confirmationDeadline = $transaction->confirmationDeadline();
                if ($confirmationDeadline && $confirmationDeadline->time_value) {
                    $formData['timeToJoin'] = $confirmationDeadline->time_value;
                } else {
                    // Fallback: convert offer_deadline back to simple time format (e.g., "24h" or "2d")
                    $formData['timeToJoin'] = $transaction->offer_deadline ? $this->formatTimeToSimpleFormat($transaction->offer_deadline) : null;
                }
                $formData['timeToConfirm'] = null;
            } else {
                // For private transactions, use timeToConfirm
                $formData['timeToConfirm'] = $transaction->offer_deadline ? $this->formatTimeFromHours($transaction->offer_deadline) : null;
                $formData['timeToJoin'] = null;
            }
            
            $formData['buyerCountry'] = $buyerCountryId ?? null;
        } else {
            // Add service-specific fields for service transactions
            $formData['serviceStartDate'] = $transaction->service_start_date ? $transaction->service_start_date->format('Y-m-d') : null;
            $formData['serviceDeadline'] = $transaction->service_deadline ? $transaction->service_deadline->format('Y-m-d') : null;
            $formData['serviceDetails'] = $transaction->service_details;
        }

        // Add other party info if it's not a public transaction
        if ($transaction->type !== 'public') {
            $otherParty = $transaction->buyer_id === $user->id ? $transaction->seller : $transaction->buyer;
            if ($otherParty) {
                $formData['otherParty'] = [
                    'id' => $otherParty->id,
                    'name' => $otherParty->name(),
                    'username' => '@' . $otherParty->username,
                    'avatar' => $otherParty->avatar,
                    'verified' => $otherParty->verified,
                ];
            }
        }

        // Add delivery details if available (only for product transactions)
        if ($transaction->transaction_type === 'product') {
            // Only set delivery address and shipping provider if not TBD shipping
            if (!($transaction->type === 'public' && !$transaction->shipping_company_id)) {
                if ($transaction->deliveryDetails) {
                    $formData['deliveryAddress'] = [
                        'id' => null, // Don't reuse the same address ID
                        'title' => $transaction->deliveryDetails->address_title,
                        'recipient' => $transaction->deliveryDetails->recipient_name,
                        'phone' => $transaction->deliveryDetails->recipient_phone,
                        'street_line' => $transaction->deliveryDetails->street_line,
                        'city' => $transaction->deliveryDetails->city,
                        'state' => $transaction->deliveryDetails->state,
                        'zip' => $transaction->deliveryDetails->zip_code,
                        'country' => $transaction->deliveryDetails->country,
                    ];

                    // Add shipping provider info
                    if ($transaction->deliveryDetails->shippingCompany) {
                        $formData['shippingProvider'] = [
                            'id' => $transaction->deliveryDetails->shippingCompany->id,
                            'name' => $transaction->deliveryDetails->shippingCompany->name,
                            'image' => $transaction->deliveryDetails->shippingCompany->image,
                            'price' => $transaction->deliveryDetails->shippingCompany->price,
                        ];
                        $formData['shippingTBD'] = false;
                    }
                } elseif ($transaction->shippingCompany) {
                    // Fallback to main shipping company
                    $formData['shippingProvider'] = [
                        'id' => $transaction->shippingCompany->id,
                        'name' => $transaction->shippingCompany->name,
                        'image' => $transaction->shippingCompany->image,
                        'price' => $transaction->shippingCompany->price,
                    ];
                    $formData['shippingTBD'] = false;
                }
            }
        }

        return Inertia::render('Transaction/Create', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'categories' => $categories,
            'countries' => $countries,
            'user' => $userData,
            'form_data' => $formData,
            'isReplicating' => true,
            'originalTransaction' => $transaction->reference_code,
        ]);
    }

    public function update($referenceCode, Request $request)
    {
        $user = Auth::user();
        $transaction = \App\Models\Transaction::with([
            'product',
            'buyer',
            'seller',
            'shippingCompany',
            'deliveryDetails',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'unauthorizedAccessToTransaction'),
            ], 403);
        }

        // Check if transaction is editable
        if (!in_array($transaction->status, [
            TransactionStatus::PENDING->value,        // 0
            TransactionStatus::WAITING_CONFIRMATION->value,  // 1
            TransactionStatus::ACCEPTED->value,        // 2
        ])) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'transactionNotEditable'),
            ], 400);
        }

        try {
            \Log::info('Starting transaction update', [
                'transaction_reference_code' => $referenceCode,
                'user_id' => $user->id,
                'request_data' => $request->all(),
            ]);

            DB::beginTransaction();

            // Parse JSON data from FormData if needed
            $productData = null;
            $partiesData = null;
            $deliveryData = null;

            if ($request->has('product')) {
                $productData = is_string($request->input('product')) ? json_decode($request->input('product'), true) : $request->input('product');
            }

            if ($request->has('parties')) {
                $partiesData = is_string($request->input('parties')) ? json_decode($request->input('parties'), true) : $request->input('parties');
            }

            if ($request->has('delivery')) {
                $deliveryData = is_string($request->input('delivery')) ? json_decode($request->input('delivery'), true) : $request->input('delivery');
            }

            // Update product details
            if ($productData) {
                $transaction->product->update([
                    'title' => $productData['title'] ?? $transaction->product->title,
                    'category_id' => $productData['categoryId'] ?: $transaction->product->category_id,
                    'link' => $productData['productLink'] ?? $transaction->product->link,
                    'condition' => $productData['condition'] ?? $transaction->product->condition,
                    'price' => $productData['price'] ?? $transaction->product->price,
                ]);
            }

            // Update parties if changed
            if ($partiesData) {
                if (isset($partiesData['buyer']) && $partiesData['buyer']) {
                    $transaction->buyer_id = $partiesData['buyer']['id'];
                }
                if (isset($partiesData['seller']) && $partiesData['seller']) {
                    $transaction->seller_id = $partiesData['seller']['id'];
                }
                if (isset($partiesData['isPublic'])) {
                    $transaction->type = $partiesData['isPublic'] ? 'public' : 'private';
                }
            }

            // Update delivery details
            if ($deliveryData) {
                // Get existing delivery details or create new one with defaults
                $deliveryDetails = $transaction->deliveryDetails;

                if (!$deliveryDetails) {
                    $deliveryDetails = new \App\Models\TransactionDeliveryDetails;
                    // Set required defaults for new delivery details
                    $deliveryDetails->recipient_name = 'Recipient';
                    $deliveryDetails->recipient_phone = 'N/A';
                    $deliveryDetails->street_line = 'N/A';
                    $deliveryDetails->city = 'N/A';
                    $deliveryDetails->country = 'N/A';
                }

                // Handle shipping data
                if (isset($deliveryData['shipping'])) {
                    $shippingData = $deliveryData['shipping'];

                    \Log::info('Shipping data received:', [
                        'shipping_data' => $shippingData,
                        'provider_isset' => isset($shippingData['provider']),
                        'provider_value' => $shippingData['provider'] ?? null,
                    ]);

                    // Update shipping cost payer
                    $deliveryDetails->shipping_cost_on = $shippingData['payer'] ?? $deliveryDetails->shipping_cost_on ?? 'buyer';

                    // Update time to post
                    if (isset($shippingData['timeToPost'])) {
                        $deliveryDetails->shipping_time_hours = $this->convertTimeToHours($shippingData['timeToPost']);
                    }

                    // Update shipping company
                    if (isset($shippingData['provider']) && $shippingData['provider']) {
                        $deliveryDetails->shipping_company_id = $shippingData['provider']['id'];
                        $transaction->shipping_company_id = $shippingData['provider']['id'];
                        \Log::info('Shipping company ID set:', [
                            'delivery_details_id' => $shippingData['provider']['id'],
                            'transaction_id' => $shippingData['provider']['id'],
                        ]);
                    } else {
                        \Log::warning('Shipping provider not set or empty:', [
                            'isset' => isset($shippingData['provider']),
                            'empty' => empty($shippingData['provider']),
                            'provider' => $shippingData['provider'] ?? 'null',
                        ]);
                    }

                    // Update package size
                    if (isset($shippingData['packageSize']) && $shippingData['packageSize']) {
                        $transaction->shipping_package_size_id = is_array($shippingData['packageSize']) ?
                            $shippingData['packageSize']['id'] : $shippingData['packageSize'];
                    }

                    // Update parcel machine
                    if (isset($shippingData['parcelMachine']) && $shippingData['parcelMachine']) {
                        $transaction->parcel_machine_id = is_array($shippingData['parcelMachine']) ?
                            $shippingData['parcelMachine']['id'] : $shippingData['parcelMachine'];
                    } else {
                        $transaction->parcel_machine_id = null;
                    }

                    // Update manual shipping cost
                    if (isset($shippingData['manualCost'])) {
                        $transaction->manual_shipping_cost = $shippingData['manualCost'];
                    }

                    // Update buyer country
                    if (isset($shippingData['buyerCountry'])) {
                        $transaction->buyer_country_id = $shippingData['buyerCountry'];
                    }

                    // Handle address data if provider requires address
                    if (isset($shippingData['address']) && $shippingData['address']) {
                        $addressData = $shippingData['address'];

                        if (is_string($addressData)) {
                            // If it's a string, use it as street_line
                            $deliveryDetails->street_line = $addressData;
                            // Set default values for required fields if not provided
                            if (!$deliveryDetails->recipient_name) {
                                $deliveryDetails->recipient_name = 'Recipient';
                            }
                            if (!$deliveryDetails->recipient_phone) {
                                $deliveryDetails->recipient_phone = 'N/A';
                            }
                            if (!$deliveryDetails->city) {
                                $deliveryDetails->city = 'City';
                            }
                            if (!$deliveryDetails->country) {
                                $deliveryDetails->country = 'Country';
                            }
                        } elseif (is_array($addressData)) {
                            // If it's an object/array, extract individual fields
                            $deliveryDetails->recipient_name = $addressData['recipient_name'] ?? $deliveryDetails->recipient_name ?? 'Recipient';
                            $deliveryDetails->recipient_phone = $addressData['recipient_phone'] ?? $deliveryDetails->recipient_phone ?? 'N/A';
                            $deliveryDetails->address_title = $addressData['title'] ?? $addressData['address_title'] ?? $deliveryDetails->address_title;
                            $deliveryDetails->street_line = $addressData['street_line'] ?? $addressData['address'] ?? $deliveryDetails->street_line ?? 'Street';
                            $deliveryDetails->city = $addressData['city'] ?? $deliveryDetails->city ?? 'City';
                            $deliveryDetails->state = $addressData['state'] ?? $deliveryDetails->state;
                            $deliveryDetails->zip_code = $addressData['zip_code'] ?? $deliveryDetails->zip_code;
                            $deliveryDetails->country = $addressData['country'] ?? $deliveryDetails->country ?? 'Country';
                        }
                    }
                }

                // Save delivery details
                if (!$transaction->deliveryDetails) {
                    $deliveryDetails->transaction_id = $transaction->id;
                }

                $deliveryDetails->save();

                // Handle file uploads during editing
                if ($request->hasFile('files')) {
                    $uploadedFiles = [];
                    foreach ($request->file('files') as $file) {
                        $path = $file->store('transaction-files', 'hetzner');
                        $uploadedFiles[] = [
                            'name' => $file->getClientOriginalName(),
                            'path' => $path,
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                        ];
                    }

                    // Update product description to include new files
                    $currentDescription = $transaction->product->description ?? '';
                    $descriptionWithoutFiles = preg_replace('/\s*Files: \[.*\]\s*$/', '', $currentDescription);
                    $newDescription = trim($descriptionWithoutFiles);

                    if (!empty($deliveryData['description'])) {
                        $newDescription = $deliveryData['description'];
                    }

                    if (!empty($uploadedFiles)) {
                        $newDescription .= "\n\nFiles: " . json_encode($uploadedFiles);
                    }

                    $transaction->product->description = $newDescription;
                    $transaction->product->save();
                } elseif (isset($deliveryData['description'])) {
                    // Update description without files
                    $currentDescription = $transaction->product->description ?? '';
                    $filesMatch = preg_match('/Files: (\[.*\])/', $currentDescription, $matches);

                    if ($filesMatch) {
                        // Keep existing files, update description
                        $transaction->product->description = $deliveryData['description'] . "\n\nFiles: " . $matches[1];
                    } else {
                        // No existing files, just update description
                        $transaction->product->description = $deliveryData['description'];
                    }
                    $transaction->product->save();
                }

                // Update deadlines
                if (isset($deliveryData['timeToConfirm'])) {
                    $transaction->offer_deadline = $this->convertTimeToHours($deliveryData['timeToConfirm']);
                }
                if (isset($deliveryData['paymentDeadline'])) {
                    // Convert hours to timestamp (payment deadline is a timestamp field)
                    $hours = $this->convertTimeToHours($deliveryData['paymentDeadline']);
                    $transaction->payment_deadline = now()->addHours($hours);
                }
                // Description is handled above in the product update section
            }

            // Reset transaction status to waiting for seller confirmation
            $transaction->status = TransactionStatus::WAITING_CONFIRMATION->value;

            if (Auth::user()->id === $transaction->seller->id) {
                $transaction->seller_confirmed_at = now();
                $transaction->buyer_confirmed_at = null;
            } else {
                $transaction->buyer_confirmed_at = now();
                $transaction->seller_confirmed_at = null;
            }

            $transaction->save();

            \Log::info('Transaction updated successfully', [
                'transaction_reference_code' => $referenceCode,
                'new_status' => $transaction->status,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'transactionUpdatedSuccessfully'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Transaction update error: ' . $e->getMessage(), [
                'transaction_reference_code' => $referenceCode,
                'user_id' => $user->id,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Provide more specific error messages
            $errorKey = 'errorUpdatingTransaction';

            if (str_contains($e->getMessage(), 'Could not parse')) {
                $errorKey = 'invalidTimeFormat';
            } elseif (str_contains($e->getMessage(), 'Column') && str_contains($e->getMessage(), 'cannot be null')) {
                $errorKey = 'requiredFieldMissing';
            } elseif (str_contains($e->getMessage(), 'shipping_company_id')) {
                $errorKey = 'shippingProviderRequired';
            }

            return $this->jsonMessage(Auth::user(), $errorKey, [], 500, false);
        }
    }

    /**
     * Update a service transaction (service-specific fields and validation)
     */
    public function updateService($referenceCode, Request $request)
    {
        $user = Auth::user();
        $transaction = \App\Models\Transaction::with([
            'product',
            'buyer',
            'seller',
            'deliveryDetails',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Ensure this is a service transaction
        if ($transaction->transaction_type !== 'service') {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'actionOnlyForServiceTransactions'),
            ], 400);
        }

        // Check user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'unauthorizedAccessToTransaction'),
            ], 403);
        }

        // Check editable statuses for service transactions
        if (!in_array($transaction->status, [
            ServiceTransactionStatus::PENDING->value,
            ServiceTransactionStatus::WAITING_CONFIRMATION->value,
            ServiceTransactionStatus::ACCEPTED->value,
        ])) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'transactionNotEditable'),
            ], 400);
        }

        try {
            \Log::info('Starting service transaction update', [
                'transaction_reference_code' => $referenceCode,
                'user_id' => $user->id,
                'request_data' => $request->all(),
            ]);

            DB::beginTransaction();

            // Parse JSON data from FormData if needed
            $productData = $request->has('product') ? (is_string($request->input('product')) ? json_decode($request->input('product'), true) : $request->input('product')) : $request->input('product');
            $partiesData = $request->has('parties') ? (is_string($request->input('parties')) ? json_decode($request->input('parties'), true) : $request->input('parties')) : $request->input('parties');
            $deliveryData = $request->has('delivery') ? (is_string($request->input('delivery')) ? json_decode($request->input('delivery'), true) : $request->input('delivery')) : $request->input('delivery');
            $serviceData = $request->has('service') ? (is_string($request->input('service')) ? json_decode($request->input('service'), true) : $request->input('service')) : $request->input('service');

            // Validate minimal required fields for service
            $validated = $request->validate([
                'product.categoryId' => 'required|exists:categories,id',
                'product.title' => 'required|string|max:255',
                'product.price' => 'required|numeric|min:0.01',
                'parties.role' => 'required|in:buyer,seller',
                'parties.isPublic' => 'required|boolean',
                'parties.buyer.id' => 'nullable|exists:users,id',
                'parties.seller.id' => 'nullable|exists:users,id',
                'delivery.paymentDeadline' => 'required|string',
                'service.startDate' => 'required|date|after_or_equal:today',
                'service.deadline' => 'required|date|after:service.startDate',
                'service.description' => 'required|string|min:10',
                'files.*' => 'nullable|file|max:5120',
            ]);

            // Update product details (title/category/price)
            if ($productData) {
                $transaction->product->update([
                    'title' => $productData['title'] ?? $transaction->product->title,
                    'category_id' => $productData['categoryId'] ?: $transaction->product->category_id,
                    'price' => $productData['price'] ?? $transaction->product->price,
                ]);
            }

            // Update parties
            if ($partiesData) {
                if (isset($partiesData['buyer']) && $partiesData['buyer']) {
                    $transaction->buyer_id = $partiesData['buyer']['id'];
                }
                if (isset($partiesData['seller']) && $partiesData['seller']) {
                    $transaction->seller_id = $partiesData['seller']['id'];
                }
                if (isset($partiesData['isPublic'])) {
                    $transaction->type = $partiesData['isPublic'] ? 'public' : 'private';
                }
            }

            // Update service fields on transaction
            if ($serviceData) {
                $transaction->service_start_date = $serviceData['startDate'] ?? $transaction->service_start_date;
                $transaction->service_deadline = $serviceData['deadline'] ?? $transaction->service_deadline;
                $transaction->service_details = $serviceData['description'] ?? $transaction->service_details;

                // Also mirror description to product description to keep attachments convention
                $currentDescription = $transaction->product->description ?? '';
                $filesMatch = preg_match('/Files: (\[.*\])/', $currentDescription, $matches) ? $matches[1] : null;
                $baseDescription = $serviceData['description'] ?? $currentDescription;
                if ($filesMatch) {
                    $transaction->product->description = trim($baseDescription) . "\n\nFiles: " . $filesMatch;
                } else {
                    $transaction->product->description = $baseDescription;
                }
                $transaction->product->save();
            }

            // Handle payment deadline
            if ($deliveryData && isset($deliveryData['paymentDeadline'])) {
                $hours = $this->convertTimeToHours($deliveryData['paymentDeadline']);
                $transaction->payment_deadline = now()->addHours($hours);
            }

            // Handle new files (append to product description JSON list)
            if ($request->hasFile('files')) {
                $uploadedFiles = [];
                foreach ($request->file('files') as $file) {
                    $path = $file->store('transaction-files', 'hetzner');
                    $uploadedFiles[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ];
                }

                $currentDescription = $transaction->product->description ?? '';
                $descriptionWithoutFiles = preg_replace('/\s*Files: \[.*\]\s*$/', '', $currentDescription);
                $newDescription = trim($descriptionWithoutFiles ?: ($serviceData['description'] ?? ''));
                if (!empty($uploadedFiles)) {
                    $newDescription .= "\n\nFiles: " . json_encode($uploadedFiles);
                }
                $transaction->product->description = $newDescription;
                $transaction->product->save();
            }

            // Reset status to waiting confirmation for services
            $transaction->status = ServiceTransactionStatus::WAITING_CONFIRMATION->value;
            if (Auth::user()->id === $transaction->seller->id) {
                $transaction->seller_confirmed_at = now();
                $transaction->buyer_confirmed_at = null;
            } else {
                $transaction->buyer_confirmed_at = now();
                $transaction->seller_confirmed_at = null;
            }

            $transaction->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'transactionUpdatedSuccessfully'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->jsonValidationMessage(Auth::user(), 'validationFailed', $e->errors());
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Service transaction update error: ' . $e->getMessage(), [
                'transaction_reference_code' => $referenceCode,
                'user_id' => $user->id,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->jsonMessage(Auth::user(), 'errorUpdatingTransaction', [], 500, false);
        }
    }

    public function payment($referenceCode)
    {
        $user = Auth::user();
        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer',
            'seller',
            'creator',
            'shippingCompany',
            'shippingPackageSize',
            'shipping',
            'deliveryDetails.shippingCompany',
            'parcelMachine',
            'buyerCountry',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            abort(403, 'Unauthorized access to transaction');
        }

        // Check if transaction is in payment state
        if ($transaction->status !== \App\TransactionStatus::ACCEPTED->value) {
            return redirect()->route('transaction.show', $referenceCode)
                ->with('error', 'Transaction is not ready for payment');
        }

        // Calculate payment breakdown using the service
        $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $user);

        // Get available discount codes for the user
        $availableDiscountCodes = [];
        try {
            $discountService = app(\App\Services\DiscountService::class);
            $availableDiscountCodes = $discountService->getAvailableDiscountCodesForTransaction($user);
        } catch (\Exception $e) {
            \Log::error('Error getting discount codes for user: ' . $e->getMessage());
        }

        // Format transaction for frontend
        $formattedTransaction = $this->formatTransactionForFrontend($transaction, $user);

        // Add accurate payment data
        $formattedTransaction['paymentBreakdown'] = $paymentBreakdown;
        $formattedTransaction['shippingCostOn'] = $transaction->shipping_cost_on;
        $formattedTransaction['shippingCompanyName'] = $transaction->shippingCompany?->name;
        $formattedTransaction['timeLeftToConfirm'] = $this->calculateTimeLeft($transaction->confirmation_deadline);
        $formattedTransaction['deliveryTimeToPost'] = $transaction->shipping_time ? $this->formatTimeFromHours($transaction->shipping_time) : null;

        return Inertia::render('Transaction/Payment', [
            'transaction' => $formattedTransaction,
            'userWalletBalance' => $user->balance ?? 0, // Get from user's wallet
            'pinEnabled' => $user->pin_enabled ?? false, // Add PIN status
            'availableDiscountCodes' => $availableDiscountCodes, // Add available discount codes
        ]);
    }

    public function processPayment($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with([
                'product',
                'shippingCompany',
                'seller',
            ])->where('reference_code', $referenceCode)->firstOrFail();

            // Validate request
            $validated = $request->validate([
                'method' => 'required|in:wallet,bank',
                'amount' => 'required|numeric|min:0',
            ]);

            // Check if user is the buyer (only buyer can pay)
            if ($transaction->buyer_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'onlyBuyerCanMakePayment'),
                ], 403);
            }

            // Check transaction status
            if (
                $transaction->status !== \App\TransactionStatus::ACCEPTED->value
                ||
                ($transaction->isServiceTransaction() && $transaction->status !== \App\ServiceTransactionStatus::ACCEPTED->value)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'transactionNotPayable'),
                ], 400);
            }

            // Calculate and validate payment amount
            $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $user);
            $expectedAmount = $paymentBreakdown['total'];

            if (abs($validated['amount'] - $expectedAmount) > 0.01) { // Allow for small rounding differences
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'paymentAmountMismatch'),
                ], 400);
            }

            // Process wallet payment
            if ($validated['method'] === 'wallet') {
                return DB::transaction(function () use ($user, $expectedAmount, $transaction, $paymentBreakdown, $request) {
                    $walletBalance = $user->balance ?? 0;

                    if ($walletBalance < $expectedAmount) {
                        return response()->json([
                            'success' => false,
                            'message' => $this->getMessage(Auth::user(), 'insufficientWalletBalance'),
                        ], 400);
                    }

                    // Cancel any pending invoices for this transaction
                    $this->cancelPendingInvoices($transaction->id, $user->id);

                    // Commission is paid by buyer, not deducted from seller
                    $commission = $paymentBreakdown['buyerCommission'];

                    // Process buyer's payment
                    $buyerBalanceBefore = $user->balance;
                    $buyerBalanceAfter = $buyerBalanceBefore - $expectedAmount;

                    // Create buyer's wallet transaction record
                    $buyerWalletTransaction = WalletTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'transaction_payment',
                        'amount' => -$expectedAmount, // Negative for buyer (deduction)
                        'balance_before' => $buyerBalanceBefore,
                        'balance_after' => $buyerBalanceAfter,
                        'status' => 'completed',
                        'description' => 'Payment for transaction #' . $transaction->reference_code . ' - ' . $transaction->product->title,
                        'related_transaction_id' => $transaction->id,
                        'metadata' => [
                            'payment_breakdown' => $paymentBreakdown,
                            'payment_method' => 'wallet',
                            'commission_deducted' => $commission,
                        ],
                        'processed_at' => now(),
                    ]);

                    // Generate transaction receipt
                    $receipt = TransactionReceipt::create([
                        'user_id' => $user->id,
                        'transaction_id' => $transaction->id,
                        'wallet_transaction_id' => $buyerWalletTransaction->id,
                        'amount' => $expectedAmount,
                        'receipt_number' => TransactionReceipt::generateReceiptNumber(),
                        'payment_method' => 'wallet',
                        'generated_at' => now(),
                        'sent_at' => now(),
                        'metadata' => [
                            'payment_breakdown' => $paymentBreakdown,
                            'buyer_name' => $user->name(),
                            'seller_name' => $transaction->seller->name(),
                            'product_title' => $transaction->product->title,
                            'commission_deducted' => $commission,
                        ],
                    ]);

                    // Send receipt email to buyer
                    try {
                        Mail::to($user->email)->send(new TransactionReceiptMail($receipt));
                    } catch (\Exception $e) {
                        \Log::error('Failed to send transaction receipt email', [
                            'user_id' => $user->id,
                            'receipt_number' => $receipt->receipt_number,
                            'error' => $e->getMessage(),
                        ]);
                    }

                    // Send payment notification email to seller
                    try {
                        Mail::to($transaction->seller->email)->send(new \App\Mail\SellerPaymentNotificationMail(
                            $transaction,
                            $user,
                            $transaction->seller,
                            $paymentBreakdown
                        ));
                    } catch (\Exception $e) {
                        \Log::error('Failed to send seller payment notification email', [
                            'seller_id' => $transaction->seller->id,
                            'transaction_id' => $transaction->id,
                            'error' => $e->getMessage(),
                        ]);
                    }

                    // Deduct from buyer's wallet
                    $user->balance = $buyerBalanceAfter;
                    $user->save();

                    // Note: Seller will be paid when delivery is confirmed, not during payment

                    // Update transaction status based on transaction type
                    if ($transaction->isServiceTransaction()) {
                        // For service transactions, set to ACCEPTED (payment completed, waiting for service start)
                        $transaction->update([
                            'status' => \App\ServiceTransactionStatus::IN_PROGRESS->value,
                            'payment_completed_at' => now(),
                        ]);
                    } else {
                        // For product transactions, set to COMPLETED (payment successful, waiting for seller to ship)
                        $transaction->update([
                            'status' => \App\TransactionStatus::COMPLETED->value,
                            'payment_completed_at' => now(),
                        ]);
                    }

                    // Record payment completion in history
                    TransactionHistoryService::recordPaymentCompleted($transaction, $user, $request);

                    // Record discount code usage if a discount was applied
                    if (isset($paymentBreakdown['currentUserDiscount']) &&
                        $paymentBreakdown['currentUserDiscount']['type'] === 'code' &&
                        $paymentBreakdown['currentUserDiscount']['discount_code']) {

                        $discountCode = $paymentBreakdown['currentUserDiscount']['discount_code'];
                        $originalCommission = $paymentBreakdown['originalBuyerCommission'];
                        $finalCommission = $paymentBreakdown['buyerCommission'];
                        $discountAmount = $originalCommission - $finalCommission;

                        // Create discount code usage record
                        \App\Models\DiscountCodeUsage::create([
                            'discount_code_id' => $discountCode['id'],
                            'user_id' => $user->id,
                            'transaction_id' => $transaction->id,
                            'discount_amount' => $discountAmount,
                            'original_amount' => $originalCommission,
                            'final_amount' => $finalCommission,
                            'used_at' => now(),
                            'metadata' => [
                                'payment_breakdown' => $paymentBreakdown,
                                'discount_code_details' => $discountCode,
                                'transaction_reference' => $transaction->reference_code,
                            ],
                        ]);

                        // Increment usage count for count-based discount codes
                        if ($discountCode['type'] === 'count_based') {
                            $discountCodeModel = \App\Models\DiscountCode::find($discountCode['id']);
                            if ($discountCodeModel) {
                                $discountCodeModel->increment('current_usage_count');
                            }
                        }
                    }

                    // Send notifications to both parties
                    $seller = $transaction->seller;
                    $this->createWalletPaymentNotification($user, $transaction, $paymentBreakdown);
                    $this->createPaymentReceivedNotification($seller, $transaction, $paymentBreakdown);

                    return response()->json([
                        'success' => true,
                        'message' => $this->getMessage(Auth::user(), 'paymentProcessedSuccessfully'),
                        'transaction' => $this->formatTransactionForFrontend($transaction, $user),
                        'receiptNumber' => $receipt->receipt_number,
                        'email' => $user->email,
                    ]);
                });
            }

            // Process bank payment via EveryPay
            if ($validated['method'] === 'bank') {
                try {
                    // Cancel any pending invoices for this transaction
                    $this->cancelPendingInvoices($transaction->id, $user->id);

                    // Get financial settings for fee calculation
                    $financialSettings = \App\Models\FinancialSettings::getActive();
                    $fee = $financialSettings ? $financialSettings->online_banking_fee_after : 1.00;
                    $totalAmountWithFee = $expectedAmount + $fee;

                    $everyPayService = new EveryPayService;
                    $callbackUrl = route('transaction.payment.everypay.callback');
                    $result = $everyPayService->initiateOneOffPayment($totalAmountWithFee, $callbackUrl);

                    if (!$result['success']) {
                        return response()->json([
                            'success' => false,
                            'message' => $result['error'] ?? 'Failed to initiate payment',
                        ], 400);
                    }

                    // Store payment record with transaction reference
                    $payment = EveryPayPayment::create([
                        'user_id' => $user->id,
                        'transaction_id' => $transaction->id,
                        'payment_reference' => $result['data']['payment_reference'],
                        'order_reference' => $result['data']['order_reference'],
                        'amount' => $expectedAmount,
                        'currency' => 'EUR',
                        'payment_type' => 'transaction_payment',
                        'payment_state' => $result['data']['payment_state'],
                        'payment_data' => $result['data'],
                        'payment_created_at' => $result['data']['payment_created_at'],
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => $this->getMessage(Auth::user(), 'paymentInitiatedSuccessfully'),
                        'payment_reference' => $result['data']['payment_reference'],
                        'redirect_url' => $result['redirect_url'],
                    ]);

                } catch (\Exception $e) {
                    Log::error('Transaction EveryPay payment initiation failed: ' . $e->getMessage());

                    return response()->json([
                        'success' => false,
                        'message' => $this->getMessage(Auth::user(), 'failedToInitiatePayment'),
                    ], 500);
                }
            }

        } catch (\Exception $e) {
            Log::error('Payment processing failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'errorProcessingPayment'),
            ], 500);
        }
    }

    public function createPaymentInvoice($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with([
                'product',
                'buyer',
                'seller',
                'shippingCompany',
            ])->where('reference_code', $referenceCode)->firstOrFail();

            // Validate request
            $validated = $request->validate([
                'payment_method' => 'required|string|in:invoice',
            ]);

            // Check if user is the buyer (only buyer can pay)
            if ($transaction->buyer_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'onlyBuyerCanCreateInvoice'),
                ], 403);
            }

            // Check if transaction is in payment state
            if ($transaction->status !== \App\TransactionStatus::ACCEPTED->value) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'transactionNotPayable'),
                ], 400);
            }

            // Cancel any existing pending invoices for this transaction
            $this->cancelPendingInvoices($transaction->id, $user->id);

            // Calculate payment breakdown
            $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $user);
            $baseAmount = $paymentBreakdown['total'];

            // Get financial settings for fee calculation
            $financialSettings = \App\Models\FinancialSettings::getActive();
            $fee = $financialSettings ? $financialSettings->invoice_fee_after : 0.00;
            $totalAmount = $baseAmount + $fee;

            // Create transaction invoice
            $invoice = TransactionInvoice::create([
                'user_id' => $user->id,
                'transaction_id' => $transaction->id,
                'amount' => $baseAmount,
                'invoice_number' => TransactionInvoice::generateInvoiceNumber(),
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'expires_at' => now()->addDays(30), // Invoice expires in 30 days
                'sent_at' => now(),
                'metadata' => [
                    'user_email' => $user->email,
                    'user_name' => $user->name(),
                    'transaction_id' => $transaction->id,
                    'product_title' => $transaction->product->title,
                    'payment_breakdown' => $paymentBreakdown,
                    'created_via' => 'payment_modal',
                    'base_amount' => $baseAmount,
                    'fee' => $fee,
                    'total_amount' => $totalAmount,
                ],
            ]);

            // Send email to buyer with PDF attachment
            $emailSent = false;
            try {
                Mail::to($user->email)->send(new TransactionInvoiceMail($invoice));
                $emailSent = true;
            } catch (\Exception $e) {
                \Log::error('Failed to send transaction invoice email', [
                    'user_id' => $user->id,
                    'invoice_number' => $invoice->invoice_number,
                    'error' => $e->getMessage(),
                ]);
            }

            // Send notification to buyer about invoice issued
            $this->createInvoiceIssuedNotification($user, $transaction, $invoice->invoice_number);

            // Return JSON response with redirect URL for frontend to handle
            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), $emailSent ? 'invoiceCreatedAndSentSuccessfully' : 'invoiceCreatedButEmailFailed'),
                'invoice_number' => $invoice->invoice_number,
                'email' => $user->email,
                'email_sent' => $emailSent,
                'redirect_url' => route('transaction.payment.success', [
                    'transactionId' => $transaction->id,
                    'amount' => $totalAmount,
                    'method' => 'invoice',
                    'invoiceNumber' => $invoice->invoice_number,
                    'email' => $user->email,
                ]),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'validationFailed'),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Transaction invoice creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'failedToCreateInvoice'),
            ], 500);
        }
    }

    public function paymentSuccess(Request $request)
    {
        // Handle both POST and GET requests
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'transactionId' => 'required|exists:transactions,id',
                'amount' => 'required|numeric',
                'method' => 'required|string',
            ]);
        } else {
            // For GET requests, get parameters from query string
            $validated = [
                'transactionId' => $request->get('transactionId'),
                'amount' => $request->get('amount'),
                'method' => $request->get('method'),
            ];

            // Validate manually for GET requests
            if (!$validated['transactionId'] || !$validated['amount'] || !$validated['method']) {
                abort(400, 'Missing required parameters');
            }

            // Check if transaction exists
            if (!\App\Models\Transaction::where('id', $validated['transactionId'])->exists()) {
                abort(404, 'Transaction not found');
            }

            // Validate amount is numeric
            if (!is_numeric($validated['amount'])) {
                abort(400, 'Invalid amount');
            }
        }

        $user = Auth::user();
        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer',
            'seller',
        ])->findOrFail($validated['transactionId']);

        // Verify user has access to this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            abort(403, 'Unauthorized access to transaction');
        }

        // Get invoice number if this is an invoice payment
        $invoiceNumber = null;
        if ($validated['method'] === 'invoice') {
            $invoice = TransactionInvoice::where('transaction_id', $transaction->id)
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->latest()
                ->first();
            $invoiceNumber = $invoice ? $invoice->invoice_number : null;
        }

        return Inertia::render('Transaction/PaymentSuccess', [
            'transaction' => $this->formatTransactionForFrontend($transaction, $user),
            'paymentAmount' => (float)$validated['amount'],
            'paymentMethod' => $validated['method'],
            'receiptNumber' => $request->get('receiptNumber'),
            'invoiceNumber' => $request->get('invoiceNumber') ?? $invoiceNumber,
            'email' => $request->get('email'),
        ]);
    }

    public function success(Request $request)
    {
        // Convert time string to minutes for the existing success page
        $timeInMinutes = $this->convertTimeToMinutes($request->timeToConfirm);

        // Get transaction to fetch reference code and short code
        $transaction = \App\Models\Transaction::find($request->id);
        $referenceCode = $transaction ? $transaction->reference_code : $request->id;
        $shortCode = $transaction ? $transaction->short_code : null;

        return Inertia::render('Transaction/TransactionSuccess', [
            'referenceCode' => $referenceCode,
            'shortCode' => $shortCode,
            'buyerName' => $request->buyerName,
            'timeToConfirm' => $timeInMinutes,
        ]);
    }

    /**
     * Cancel all pending invoices for a transaction
     */
    private function cancelPendingInvoices($transactionId, $userId)
    {
        try {
            $pendingInvoices = TransactionInvoice::where('transaction_id', $transactionId)
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->get();

            foreach ($pendingInvoices as $invoice) {
                $invoice->markAsCancelled();
                $invoice->update([
                    'metadata' => array_merge($invoice->metadata ?? [], [
                        'cancelled_at' => now()->toISOString(),
                        'cancelled_reason' => 'New payment method selected',
                    ]),
                ]);

                \Log::info('Cancelled pending invoice', [
                    'invoice_number' => $invoice->invoice_number,
                    'transaction_id' => $transactionId,
                    'user_id' => $userId,
                ]);
            }

            return $pendingInvoices->count();
        } catch (\Exception $e) {
            \Log::error('Failed to cancel pending invoices', [
                'transaction_id' => $transactionId,
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return 0;
        }
    }

    /**
     * Convert time string to minutes
     */
    private function convertTimeToMinutes($timeString)
    {
        if (str_contains($timeString, 'h')) {
            return (int)str_replace('h', '', $timeString) * 60;
        } elseif (str_contains($timeString, 'd')) {
            return (int)str_replace('d', '', $timeString) * 24 * 60;
        } elseif (str_contains($timeString, 'm')) {
            return (int)str_replace('m', '', $timeString);
        }

        return 60; // Default to 60 minutes
    }

    /**
     * Calculate time left from a deadline
     */
    private function calculateTimeLeft($deadline)
    {
        if (!$deadline) {
            return '0h';
        }

        $now = now();
        $diffInHours = $now->diffInHours($deadline, false);

        if ($diffInHours <= 0) {
            return '0h';
        }

        // If less than 1 hour, show in minutes
        if ($diffInHours < 1) {
            $diffInMinutes = $now->diffInMinutes($deadline, false);
            if ($diffInMinutes <= 0) {
                return '0m';
            }

            return $diffInMinutes . 'm';
        }

        // If less than 24 hours, show hours and minutes
        if ($diffInHours < 24) {
            $hours = intval($diffInHours);
            $minutes = intval(($diffInHours - $hours) * 60);

            if ($minutes > 0) {
                return $hours . 'h ' . $minutes . 'm';
            }

            return $hours . 'h';
        }

        // If 24 hours or more, show days and hours
        $days = intval($diffInHours / 24);
        $remainingHours = intval($diffInHours % 24);

        if ($remainingHours > 0) {
            return $days . 'd ' . $remainingHours . 'h';
        }

        return $days . 'd';
    }

    /**
     * Format time from hours to readable string
     */
    private function formatTimeFromHours($hours)
    {
        if (!$hours) {
            return '0h';
        }

        // If less than 1 hour, show in minutes
        if ($hours < 1) {
            $minutes = intval($hours * 60);

            return $minutes . 'm';
        }

        // If less than 24 hours, show hours and minutes
        if ($hours < 24) {
            $wholeHours = intval($hours);
            $minutes = intval(($hours - $wholeHours) * 60);

            if ($minutes > 0) {
                return $wholeHours . 'h ' . $minutes . 'm';
            }

            return $wholeHours . 'h';
        }

        // If 24 hours or more, show days and hours
        $days = intval($hours / 24);
        $remainingHours = intval($hours % 24);

        if ($remainingHours > 0) {
            return $days . 'd ' . $remainingHours . 'h';
        }

        return $days . 'd';
    }

    /**
     * Format time from hours to simple format (e.g., "24h" or "2d")
     * This format is used for timeToJoin field which expects simple format without minutes
     */
    private function formatTimeToSimpleFormat($hours)
    {
        if (!$hours) {
            return null;
        }

        // If less than 24 hours, return in hours format
        if ($hours < 24) {
            return intval($hours) . 'h';
        }

        // If 24 hours or more, return in days format
        $days = intval($hours / 24);
        return $days . 'd';
    }

    /**
     * Confirm transaction by the invited party
     */
    public function confirm($referenceCode, Request $request)
    {
        Log::info('Confirm method called - Transaction Reference Code: ' . $referenceCode . ', User ID: ' . Auth::id());
        try {
            $user = Auth::user();
            Log::info('User retrieved: ' . $user->id);
            $transaction = \App\Models\Transaction::with(['buyer', 'seller', 'creator', 'buyerCountry'])->where('reference_code', $referenceCode)->firstOrFail();
            Log::info('Transaction retrieved: ' . $transaction->id);

            // Check if user is part of this transaction or can join a public transaction
            $isPartOfTransaction = ($transaction->buyer_id === $user->id || $transaction->seller_id === $user->id);
            $canJoinPublicTransaction = ($transaction->type === 'public' &&
                ($transaction->buyer_id === null || $transaction->seller_id === null) &&
                !$isPartOfTransaction);

            if (!$isPartOfTransaction && !$canJoinPublicTransaction) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'notAuthorizedToConfirm', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'notAuthorizedToConfirm'),
                ]);
            }

            // If joining a public transaction, assign the user to the missing role
            if ($canJoinPublicTransaction) {
                if ($transaction->buyer_id === null) {
                    $transaction->buyer_id = $user->id;
                    Log::info('Assigned user as buyer to public transaction', ['user_id' => $user->id, 'transaction_id' => $transaction->id]);
                } elseif ($transaction->seller_id === null) {
                    $transaction->seller_id = $user->id;
                    Log::info('Assigned user as seller to public transaction', ['user_id' => $user->id, 'transaction_id' => $transaction->id]);
                }

                // Update status to WAITING_CONFIRMATION now that both parties are assigned
                $transaction->status = \App\TransactionStatus::WAITING_CONFIRMATION->value;
                Log::info('Updated public transaction status to WAITING_CONFIRMATION after user joined');

                // Save the transaction with the new party assignment
                $transaction->save();

                // Refresh relationships to ensure buyer and seller are properly loaded
                $transaction->refresh();
                $transaction->load(['buyer', 'seller', 'creator', 'buyerCountry']);
            }

            // Check if user has reached transaction limit (excluding the current transaction being confirmed)
            $currentOpenCount = $user->getCurrentOpenTransactionsCount();
            $maxTransactions = $user->getMaxOpenTransactions();

            // If user is at the limit, check if this transaction is already counted in their open transactions
            if ($currentOpenCount >= $maxTransactions) {
                // Check if this specific transaction is already in their open transactions
                $isCurrentTransactionOpen = $user->buyerTransactions()
                        ->where('id', $transaction->id)
                        ->whereIn('status', [
                            \App\TransactionStatus::PENDING->value,
                            \App\TransactionStatus::WAITING_CONFIRMATION->value,
                            \App\TransactionStatus::ACCEPTED->value,
                        ])
                        ->exists() ||
                    $user->sellerTransactions()
                        ->where('id', $transaction->id)
                        ->whereIn('status', [
                            \App\TransactionStatus::PENDING->value,
                            \App\TransactionStatus::WAITING_CONFIRMATION->value,
                            \App\TransactionStatus::ACCEPTED->value,
                        ])
                        ->exists();

                // If this transaction is not in their open transactions, they can't confirm it
                if (!$isCurrentTransactionOpen) {
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'maxTransactionsReached', ['maxTransactions' => $maxTransactions], 403, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'maxTransactionsReached', ['maxTransactions' => $maxTransactions]),
                    ]);
                }
                // If this transaction is already in their open transactions, they can confirm it
            }

            // Check if user can join transaction (verification requirements)
            try {
                // Debug: Log user verification status
                Log::info('User verification check - User ID: ' . $user->id . ', Level: ' . ($user->user_level ?? 'null'));
                Log::info('User verification check - Email verified: ' . ($user->email_verified_at ? 'yes' : 'no'));
                Log::info('User verification check - Phone verified: ' . ($user->phoneVerification && $user->phoneVerification->verified ? 'yes' : 'no'));

                if (!$user->canJoinTransaction()) {
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'notEligibleToJoinTransactions', [], 403, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'notEligibleToJoinTransactions'),
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error checking canJoinTransaction: ' . $e->getMessage());
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'unableToVerifyEligibility', [], 500, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'unableToVerifyEligibility'),
                ]);
            }

            // Check transaction amount limits for joining
            try {
                Log::info('Starting transaction amount check...');
                // Make sure product relationship is loaded
                if (!$transaction->relationLoaded('product')) {
                    Log::info('Loading product relationship...');
                    $transaction->load('product');
                }

                $transactionAmount = (float)($transaction->product->price ?? 0);
                Log::info('Transaction amount: ' . $transactionAmount);
                Log::info('Calling canJoinTransactionWithAmount...');
                if (!$user->canJoinTransactionWithAmount($transactionAmount)) {
                    Log::info('User cannot join transaction with amount - getting max amount');
                    $maxAmount = $user->getMaxTransactionAmount();
                    Log::info('Max amount: ' . $maxAmount);
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'transactionAmountExceedsLimit', ['maxAmount' => $maxAmount], 403, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'transactionAmountExceedsLimit', ['maxAmount' => $maxAmount]),
                    ]);
                }
                Log::info('Transaction amount check passed');
            } catch (\Exception $e) {
                Log::error('Error checking transaction amount limits: ' . $e->getMessage());
                Log::error('Error stack trace: ' . $e->getTraceAsString());
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'unableToVerifyAmountLimits', [], 500, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'unableToVerifyAmountLimits'),
                ]);
            }

            // Check if transaction is in the right status
            Log::info('Transaction status check - Status: ' . $transaction->status . ', Expected: ' . \App\TransactionStatus::WAITING_CONFIRMATION->value . ' or ' . \App\TransactionStatus::PENDING->value . ' for public transactions');
            $allowedStatuses = [\App\TransactionStatus::WAITING_CONFIRMATION->value];

            // For public transactions, also allow PENDING status
            if ($transaction->type === 'public') {
                $allowedStatuses[] = \App\TransactionStatus::PENDING->value;
            }

            if (!in_array($transaction->status, $allowedStatuses)) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'transactionNotConfirmable', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionNotConfirmable'),
                ]);
            }

            // Check if user is not the creator (creator is auto-confirmed)
            Log::info('Creator check - Created by: ' . $transaction->created_by_user_id . ', Current user: ' . $user->id);
            if ($transaction->created_by_user_id === $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'alreadyConfirmedTransaction', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'alreadyConfirmedTransaction'),
                ]);
            }

            // Check confirmation deadline
            try {
                Log::info('Deadline check - Deadline: ' . ($transaction->confirmation_deadline ? $transaction->confirmation_deadline->toISOString() : 'null') . ', Is past: ' . ($transaction->confirmation_deadline && $transaction->confirmation_deadline->isPast() ? 'yes' : 'no'));
                if ($transaction->confirmation_deadline && $transaction->confirmation_deadline->isPast()) {
                    Log::info('Deadline has passed - updating transaction status to EXPIRED');
                    $transaction->update(['status' => \App\TransactionStatus::EXPIRED->value]);
                    if ($request->expectsJson()) {
                        return $this->jsonMessage(Auth::user(), 'confirmationDeadlinePassed', [], 400, false);
                    }

                    return back()->withErrors([
                        'general' => $this->getMessage(Auth::user(), 'confirmationDeadlinePassed'),
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error checking deadline: ' . $e->getMessage());
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'errorCheckingDeadline', [], 500, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'errorCheckingDeadline'),
                ]);
            }

            // Confirm the transaction for the current user
            Log::info('Starting confirmation process - Buyer ID: ' . $transaction->buyer_id . ', Seller ID: ' . $transaction->seller_id . ', Current user: ' . $user->id);
            Log::info('Transaction type: ' . $transaction->type . ', Transaction type: ' . $transaction->transaction_type);
            Log::info('Has delivery_address in request: ' . ($request->has('delivery_address') ? 'yes' : 'no'));

            // Handle shipping details update for TBD shipping (buyer or seller joining public transaction)
            if ($transaction->transaction_type === 'product'
                && $transaction->type === 'public'
                && !$transaction->shipping_company_id
                && $request->has('shipping_details')) {

                $shippingDetails = $request->input('shipping_details');
                Log::info('Processing shipping details from joining user', ['shipping_details' => $shippingDetails, 'user_id' => $user->id]);

                // Validate shipping details
                $shippingValidator = Validator::make($shippingDetails, [
                    'shipping_company_id' => 'required|exists:shipping_companies,id',
                    'package_size_id' => 'nullable|exists:shipping_package_sizes,id',
                    'parcel_machine_id' => 'nullable|exists:parcel_machines,id',
                    'shipping_cost' => 'required|numeric|min:0',
                    'shipping_cost_on' => 'required|in:buyer,seller',
                    'shipping_time' => 'required|string',
                    'buyer_country_id' => 'required|exists:countries,id',
                ]);

                if ($shippingValidator->fails()) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid shipping details',
                            'errors' => $shippingValidator->errors(),
                        ], 422);
                    }

                    return back()->withErrors($shippingValidator->errors());
                }

                // Update transaction with shipping details
                $transaction->shipping_company_id = $shippingDetails['shipping_company_id'];
                $transaction->shipping_package_size_id = $shippingDetails['package_size_id'] ?? null;
                $transaction->parcel_machine_id = $shippingDetails['parcel_machine_id'] ?? null;
                $transaction->manual_shipping_cost = $shippingDetails['shipping_cost'];
                $transaction->shipping_cost_on = $shippingDetails['shipping_cost_on'];
                $transaction->shipping_time = $this->convertTimeToHours($shippingDetails['shipping_time']);
                $transaction->buyer_country_id = $shippingDetails['buyer_country_id'];

                Log::info('Updated transaction with shipping details', [
                    'transaction_id' => $transaction->id,
                    'shipping_company_id' => $transaction->shipping_company_id,
                    'buyer_country_id' => $transaction->buyer_country_id,
                ]);
            }

            // Handle delivery address for product transactions (both public and private)
            // Only process if buyer is confirming and has provided an address
            if ($transaction->transaction_type === 'product'
                && $transaction->buyer_id === $user->id
                && $request->has('delivery_address')) {

                $deliveryAddress = $request->input('delivery_address');
                Log::info('Processing delivery address', ['address' => $deliveryAddress]);

                // Update delivery address in the transaction
                if (is_array($deliveryAddress)) {
                    // Resolve country name from ID if country is numeric
                    $countryName = $deliveryAddress['country'] ?? '';
                    if (is_numeric($countryName)) {
                        $country = \App\Models\Country::find($countryName);
                        $countryName = $country ? $country->name : '';
                    }

                    // Format the address data
                    $addressData = [
                        'recipient_name' => $deliveryAddress['recipient'] ?? $user->name,
                        'recipient_phone' => $deliveryAddress['phone'] ?? $user->phone,
                        'address_title' => $deliveryAddress['title'] ?? '',
                        'street_line' => $deliveryAddress['street_line'] ?? '',
                        'city' => $deliveryAddress['city'] ?? '',
                        'state' => $deliveryAddress['state'] ?? '',
                        'zip_code' => $deliveryAddress['zip'] ?? '',
                        'country' => $countryName,
                        'shipping_company_id' => $transaction->shipping_company_id,
                        'shipping_cost_on' => $transaction->shipping_cost_on ?? 'buyer',
                        'shipping_time_hours' => $transaction->shipping_time ?? null,
                    ];

                    Log::info('Formatted address data', ['addressData' => $addressData]);

                    // Update or create delivery details
                    $deliveryDetails = $transaction->deliveryDetails ?? new \App\Models\TransactionDeliveryDetails;
                    $deliveryDetails->transaction_id = $transaction->id;
                    $deliveryDetails->fill($addressData);
                    $deliveryDetails->save();

                    Log::info('Saved delivery details', ['delivery_details_id' => $deliveryDetails->id]);

                    // Update the transaction's delivery_address field
                    $formattedAddress = implode(', ', array_filter([
                        $deliveryAddress['street_line'] ?? '',
                        $deliveryAddress['city'] ?? '',
                        $deliveryAddress['state'] ?? '',
                        $deliveryAddress['zip'] ?? '',
                        $countryName,
                    ]));
                    $transaction->delivery_address = $formattedAddress;

                    Log::info('Updated delivery address for transaction', [
                        'transaction_id' => $transaction->id,
                        'address' => $formattedAddress
                    ]);
                } else {
                    Log::warning('Delivery address is not an array', ['type' => gettype($deliveryAddress)]);
                }
            } else {
                Log::info('Skipping delivery address processing', [
                    'is_product' => $transaction->transaction_type === 'product',
                    'is_buyer' => $transaction->buyer_id === $user->id,
                    'has_address' => $request->has('delivery_address')
                ]);
            }

            if ($transaction->buyer_id === $user->id) {
                $transaction->buyer_confirmed_at = now();
                Log::info('Buyer confirmed at: ' . $transaction->buyer_confirmed_at);
            } else {
                $transaction->seller_confirmed_at = now();
                Log::info('Seller confirmed at: ' . $transaction->seller_confirmed_at);
            }

            // Check if both parties have confirmed
            Log::info('Confirmation status - Buyer confirmed: ' . ($transaction->buyer_confirmed_at ? 'yes' : 'no') . ', Seller confirmed: ' . ($transaction->seller_confirmed_at ? 'yes' : 'no'));
            if ($transaction->buyer_confirmed_at && $transaction->seller_confirmed_at) {
                $transaction->status = \App\TransactionStatus::ACCEPTED->value;
                Log::info('Both parties confirmed - Setting status to ACCEPTED');
            }

            Log::info('Saving transaction...');
            $transaction->save();
            Log::info('Transaction saved successfully');

            // Record confirmation in history
            if ($transaction->buyer_id === $user->id) {
                TransactionHistoryService::recordBuyerConfirmed($transaction, $user, $request);
            } else {
                TransactionHistoryService::recordSellerConfirmed($transaction, $user, $request);
            }

            // Send notification to the other party when transaction is confirmed

            if ($transaction->buyer_confirmed_at && $transaction->seller_confirmed_at) {
                // Both parties confirmed - send notification to the creator (who needs to proceed)
                $creator = $transaction->creator;
                Log::info('Both parties confirmed - creator: ' . $creator->id . ' (' . $creator->name . ')');
                Log::info('Current user is creator: ' . ($creator->id === $user->id ? 'yes' : 'no'));

                // Only send notification to creator if they are not the current user (who just confirmed)
                if ($creator->id !== $user->id) {
                    Log::info('Sending notification to creator: ' . $creator->id . ' (' . $creator->name . ')');

                    // For public transactions, use the special join notification with email
                    if ($transaction->type === 'public') {
                        $this->createPublicTransactionJoinNotification($creator, $transaction, $user);
                    } else {
                        // For private transactions, use the regular confirmation notification
                        $this->createTransactionConfirmationNotification($creator, $transaction);
                    }
                } else {
                    Log::info('Current user is creator, not sending notification to self');
                }
            } else {
                // Only one party confirmed - this should not happen in normal flow since creator is auto-confirmed
                // But let's handle it just in case
                Log::warning('Only one party confirmed - this should not happen in normal flow', [
                    'user_id' => $user->id,
                    'user_role' => $transaction->buyer_id === $user->id ? 'buyer' : 'seller',
                    'buyer_confirmed' => $transaction->buyer_confirmed_at ? 'yes' : 'no',
                    'seller_confirmed' => $transaction->seller_confirmed_at ? 'yes' : 'no',
                ]);
            }

            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'transactionConfirmedSuccessfully');
            }

            return back()->with('success', $this->getMessage(Auth::user(), 'transactionConfirmedSuccessfully'));

        } catch (\Exception $e) {
            Log::error('Transaction confirmation failed: ' . $e->getMessage());
            Log::error('Transaction confirmation failed - Stack trace: ' . $e->getTraceAsString());
            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'errorConfirmingTransaction', [], 500, false);
            }

            return back()->withErrors([
                'general' => $this->getMessage(Auth::user(), 'errorConfirmingTransaction'),
            ]);
        }
    }

    /**
     * Close transaction by creator only when status is below ACCEPTED
     */
    public function close($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with(['buyer', 'seller', 'creator'])->where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is the creator of this transaction
            if ($transaction->created_by_user_id !== $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'onlyCreatorCanClose', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'onlyCreatorCanClose'),
                ]);
            }

            // Check if transaction can be closed (only when status is below ACCEPTED)
            $closableStatuses = [
                \App\TransactionStatus::PENDING->value,           // 0 - Transaction created, waiting for parties to join
                \App\TransactionStatus::WAITING_CONFIRMATION->value, // 1 - Waiting for buyer and seller confirmation
            ];

            if ($transaction->isServiceTransaction()) {
                $closableStatuses = [
                    \App\ServiceTransactionStatus::PENDING->value,
                    \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value,
                    \App\ServiceTransactionStatus::ACCEPTED->value,
                ];
            }

            if (!in_array($transaction->status, $closableStatuses)) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'transactionCannotBeClosed', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionCannotBeClosed'),
                ]);
            }

            // Set status to cancelled by creator
            if ($transaction->isServiceTransaction()) {
                $transaction->update(['status' => \App\ServiceTransactionStatus::CANCELLED->value]);
            } else {
                $transaction->update(['status' => \App\TransactionStatus::CANCELLED->value]);
            }

            // Record transaction closure in history
            TransactionHistoryService::recordClosed($transaction, $user, $request);

            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'transactionClosedSuccessfully');
            }

            return back()->with('success', $this->getMessage(Auth::user(), 'transactionClosedSuccessfully'));

        } catch (\Exception $e) {
            Log::error('Transaction close failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'errorClosingTransaction', [], 500, false);
            }

            return back()->withErrors([
                'general' => $this->getMessage(Auth::user(), 'errorClosingTransaction'),
            ]);
        }
    }

    /**
     * Report a transaction for review by support team
     */
    public function report($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with([
                'product',
                'buyer',
                'seller',
            ])->where('reference_code', $referenceCode)->firstOrFail();

            // Validate request
            $validated = $request->validate([
                'reason' => 'required|string|max:1000',
                'description' => 'nullable|string|max:2000',
            ]);

            // Check if user is part of this transaction
            if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'notAuthorizedToReport', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'notAuthorizedToReport'),
                ]);
            }

            // Check if transaction can be reported
            $nonReportableStatuses = [
                \App\TransactionStatus::COMPLETED->value,
                \App\TransactionStatus::SHIPPED->value,
                \App\TransactionStatus::DELIVERED->value,
                \App\TransactionStatus::CANCELLED->value,
                \App\TransactionStatus::CANCELLED_BY_BUYER->value,
                \App\TransactionStatus::CANCELLED_BY_SELLER->value,
                \App\TransactionStatus::CANCELLED_BY_ADMIN->value,
                \App\TransactionStatus::CANCELLED_BY_SYSTEM->value,
                \App\TransactionStatus::REJECTED->value,
                \App\TransactionStatus::EXPIRED->value,
                \App\TransactionStatus::DISPUTE->value,
                \App\TransactionStatus::REFUNDED->value,
                \App\TransactionStatus::REPORTED->value,
            ];

            if (in_array($transaction->status, $nonReportableStatuses)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $this->getMessage(Auth::user(), 'transactionCannotBeReported'),
                    ], 400);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionCannotBeReported'),
                ]);
            }

            // Mark transaction as reported and closed
            $transaction->update([
                'status' => \App\TransactionStatus::REPORTED->value,
            ]);

            // Record transaction report in history
            TransactionHistoryService::record(
                $transaction,
                'reported',
                'Transaction reported to support team',
                ['reason' => $validated['reason'], 'description' => $validated['description'] ?? ''],
                $user,
                $request
            );

            // Create support ticket for the report
            $supportTicket = \App\Models\SupportTicket::create([
                'user_id' => $user->id,
                'subject' => 'Transaction Report - #' . $transaction->reference_code,
                'message' => "Transaction Report\n\nReference Code: {$transaction->reference_code}\nReason: {$validated['reason']}\nDescription: {$validated['description']}\n\nTransaction Details:\n- Product: {$transaction->product->title}\n- Amount: €{$transaction->product->price}\n- Buyer: {$transaction->buyer->name()}\n- Seller: {$transaction->seller->name()}\n- Created: {$transaction->created_at->format('Y-m-d H:i:s')}",
                'priority' => 'high',
                'status' => 'open',
                'category' => 'transaction_dispute',
                'metadata' => [
                    'transaction_id' => $transaction->id,
                    'reference_code' => $transaction->reference_code,
                    'reported_by' => $user->id,
                    'reported_by_name' => $user->name(),
                    'report_reason' => $validated['reason'],
                    'report_description' => $validated['description'] ?? '',
                ],
            ]);

            // Send notification to the other party
            $otherParty = $transaction->getOtherParty($user->id);
            if ($otherParty) {
                create_notification($otherParty, [
                    'type' => \App\Models\Notification::TYPE_SUPPORT,
                    'title' => 'Transaction Reported',
                    'message' => $this->getMessage(Auth::user(), 'transactionReportedSuccessfully'),
                    'metadata' => [
                        'transaction_id' => $transaction->id,
                        'reference_code' => $transaction->reference_code,
                        'reported_by' => $user->id,
                        'reported_by_name' => $user->name(),
                        'support_ticket_id' => $supportTicket->id,
                    ],
                ]);
            }

            // Send notification to admin/support team
            $admins = User::whereIn('email', ['admin@safepocket.eu', 'skhammari@safepocket.eu'])->get();
            foreach ($admins as $admin) {
                create_notification($admin, [
                    'type' => \App\Models\Notification::TYPE_SUPPORT,
                    'title' => 'Transaction Report - #' . $transaction->reference_code,
                    'message' => $this->getMessage(Auth::user(), 'transactionReportedSuccessfully'),
                    'metadata' => [
                        'transaction_id' => $transaction->id,
                        'reference_code' => $transaction->reference_code,
                        'reported_by' => $user->id,
                        'reported_by_name' => $user->name(),
                        'support_ticket_id' => $supportTicket->id,
                        'report_reason' => $validated['reason'],
                    ],
                ]);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $this->getMessage(Auth::user(), 'transactionReportedSuccessfully'),
                    'transaction' => $this->formatTransactionForFrontend($transaction, $user),
                    'support_ticket_id' => $supportTicket->id,
                ]);
            }

            return back()->with('success', $this->getMessage(Auth::user(), 'transactionReportedSuccessfully'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'validationFailed'),
                    'errors' => $e->errors(),
                ], 422);
            }

            return back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Transaction report failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'errorReportingTransaction'),
                ], 500);
            }

            return back()->withErrors([
                'general' => $this->getMessage(Auth::user(), 'errorReportingTransaction'),
            ]);
        }
    }

    /**
     * Refuse transaction by the invited party
     */
    public function refuse($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with(['buyer', 'seller', 'creator'])->where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is part of this transaction
            if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'notAuthorizedToRefuse', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'notAuthorizedToRefuse'),
                ]);
            }

            // Determine if this is a service or product transaction
            $isServiceTransaction = $transaction->transaction_type === 'service';

            // Check if transaction is in the right status
            $waitingConfirmationStatus = $isServiceTransaction
                ? \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value
                : \App\TransactionStatus::WAITING_CONFIRMATION->value;

            if ($transaction->status !== $waitingConfirmationStatus) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'transactionNotRefusable', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionNotRefusable'),
                ]);
            }

            // Check if user is not the creator
            if ($transaction->created_by_user_id === $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'cannotRefuseOwnTransaction', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'cannotRefuseOwnTransaction'),
                ]);
            }

            // Refuse the transaction with the correct status enum
            $rejectedStatus = $isServiceTransaction
                ? \App\ServiceTransactionStatus::REJECTED->value
                : \App\TransactionStatus::REJECTED->value;

            $transaction->update(['status' => $rejectedStatus]);

            // Record transaction refusal in history
            TransactionHistoryService::record(
                $transaction,
                'refused',
                'Transaction refused by user',
                [],
                $user,
                $request
            );

            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'transactionRefusedSuccessfully');
            }

            return back()->with('success', $this->getMessage(Auth::user(), 'transactionRefusedSuccessfully'));

        } catch (\Exception $e) {
            Log::error('Transaction refusal failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'errorRefusingTransaction', [], 500, false);
            }

            return back()->withErrors([
                'general' => $this->getMessage(Auth::user(), 'errorRefusingTransaction'),
            ]);
        }
    }

    public function cancel($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with(['buyer', 'seller', 'creator'])->where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is the buyer of this transaction
            if ($transaction->buyer_id !== $user->id) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'onlyBuyerCanCancel', [], 403, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'onlyBuyerCanCancel'),
                ]);
            }

            // Check if transaction is in the right status (waiting for payment)
            if ($transaction->status !== \App\TransactionStatus::ACCEPTED->value) {
                if ($request->expectsJson()) {
                    return $this->jsonMessage(Auth::user(), 'transactionNotCancellable', [], 400, false);
                }

                return back()->withErrors([
                    'general' => $this->getMessage(Auth::user(), 'transactionNotCancellable'),
                ]);
            }

            // Cancel the transaction by buyer
            $transaction->update(['status' => \App\TransactionStatus::CANCELLED_BY_BUYER->value]);

            // Record transaction cancellation in history
            TransactionHistoryService::recordCancelled($transaction, 'Cancelled by buyer', $user, $request);

            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'transactionCancelledSuccessfully');
            }

            return back()->with('success', $this->getMessage(Auth::user(), 'transactionCancelledSuccessfully'));

        } catch (\Exception $e) {
            Log::error('Transaction cancellation failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return $this->jsonMessage(Auth::user(), 'errorCancellingTransaction', [], 500, false);
            }

            return back()->withErrors([
                'general' => $this->getMessage(Auth::user(), 'errorCancellingTransaction'),
            ]);
        }
    }

    /**
     * Format transaction data for frontend
     */
    private function formatTransactionForFrontend($transaction, $user)
    {
        $isBuyer = $transaction->buyer_id === $user->id;

        return [
            'id' => $transaction->id,
            'reference_code' => $transaction->reference_code,
            'short_code' => $transaction->short_code,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
            'type' => $transaction->type === 'public' ? 'public' : ($isBuyer ? 'buy' : 'sell'),
            'transaction_type' => $transaction->transaction_type,
            'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
            'price' => number_format($transaction->product->price, 2),
            'created_at' => $transaction->created_at->format('Y-m-d H:i'),
            'createdBy' => $transaction->created_by_user_id,
            'currentUserId' => $user->id,
            'deadlines' => TransactionDeadlineService::getDeadlineStatus($transaction),
            'confirmation_deadline' => $transaction->confirmation_deadline?->format('Y-m-d H:i:s'),
            'payment_deadline' => $transaction->payment_deadline?->format('Y-m-d H:i:s'),
            'buyer_confirmed_at' => $transaction->buyer_confirmed_at?->format('Y-m-d H:i:s'),
            'seller_confirmed_at' => $transaction->seller_confirmed_at?->format('Y-m-d H:i:s'),
            'payment_completed_at' => $transaction->payment_completed_at?->format('Y-m-d H:i:s'),
            'service_executed_at' => $transaction->service_executed_at?->format('Y-m-d H:i:s'),
            'service_confirmed_at' => $transaction->service_confirmed_at?->format('Y-m-d H:i:s'),
            'confirmedUsers' => array_filter([
                $transaction->buyer_confirmed_at ? $transaction->buyer_id : null,
                $transaction->seller_confirmed_at ? $transaction->seller_id : null,
            ]),
            'buyer' => $transaction->buyer ? [
                'id' => $transaction->buyer_id,
                'name' => $transaction->buyer->name(),
                'phone' => $transaction->buyer->user_type === 'company' ? $transaction->buyer->companyPhoneVerification?->phone_number : $transaction->buyer->phoneVerification?->phone_number ?? 'N/A',
                'country_code' =>  $transaction->buyer->user_type === 'company' ? '+' . $transaction->buyer->companyPhoneVerification?->country_code : '+' . $transaction->buyer->phoneVerification?->country_code ?? '',
                'avatar' => $transaction->buyer->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->buyer->id % 10),
                'verified' => $transaction->buyer->verified ?? false,
                'isMe' => $transaction->buyer_id === $user->id,
            ] : (!$transaction->buyer_id && $transaction->type !== 'public' ? [
                'id' => null,
                'name' => 'Inactive User',
                'phone' => 'N/A',
                'country_code' => '',
                'avatar' => 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'verified' => false,
                'isMe' => false,
            ] : null),
            'seller' => $transaction->seller ? [
                'id' => $transaction->seller_id,
                'name' => $transaction->seller->name(),
                'phone' => $transaction->seller->phoneVerification?->phone_number ?? 'N/A',
                'country_code' => $transaction->seller->phoneVerification?->country_code ? '+' . $transaction->seller->phoneVerification->country_code : '',
                'avatar' => $transaction->seller->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->seller->id % 10),
                'verified' => $transaction->seller->verified ?? false,
                'isMe' => $transaction->seller_id === $user->id,
            ] : (!$transaction->seller_id && $transaction->type !== 'public' ? [
                'id' => null,
                'name' => 'Inactive User',
                'phone' => 'N/A',
                'country_code' => '',
                'avatar' => 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'verified' => false,
                'isMe' => false,
            ] : null),
            'product' => [
                'name' => $transaction->product->title,
                'category' => $transaction->product->category->name,
                'category_id' => $transaction->product->category_id,
                'url' => $transaction->product->link ? $this->shortenUrl($transaction->product->link) : 'N/A',
                'fullUrl' => $transaction->product->link,
                'condition' => $transaction->product->condition,
                'type' => $transaction->product->type,
                'description' => $transaction->product->description,
            ],
            'service_details' => $transaction->service_details,
            'service_start_date' => $transaction->service_start_date?->format('Y-m-d'),
            'service_deadline' => $transaction->service_deadline?->format('Y-m-d'),
            'delivery_address' => $transaction->delivery_address,
            'delivery_details' => $transaction->deliveryDetails ? [
                'recipient_name' => $transaction->deliveryDetails->recipient_name,
                'recipient_phone' => $transaction->deliveryDetails->recipient_phone,
                'address_title' => $transaction->deliveryDetails->address_title,
                'street_line' => $transaction->deliveryDetails->street_line,
                'city' => $transaction->deliveryDetails->city,
                'state' => $transaction->deliveryDetails->state,
                'zip_code' => $transaction->deliveryDetails->zip_code,
                'country' => $transaction->deliveryDetails->country,
                'formatted_address' => $transaction->deliveryDetails->formatted_address,
                'shipping_company' => $transaction->deliveryDetails->shippingCompany ? [
                    'id' => $transaction->deliveryDetails->shippingCompany->id,
                    'name' => $transaction->deliveryDetails->shippingCompany->name,
                    'image' => $transaction->deliveryDetails->shippingCompany->image,
                    'price' => $transaction->deliveryDetails->shippingCompany->price,
                    'phone' => $transaction->deliveryDetails->shippingCompany->phone,
                    'email' => $transaction->deliveryDetails->shippingCompany->email,
                    'website' => $transaction->deliveryDetails->shippingCompany->website,
                    'requires_address' => $transaction->deliveryDetails->shippingCompany->requires_address,
                ] : null,
                'shipping_cost_on' => $transaction->deliveryDetails->shipping_cost_on,
                'shipping_time_hours' => $transaction->deliveryDetails->shipping_time_hours,
            ] : null,
            'shipping_company' => $transaction->shippingCompany ? [
                'id' => $transaction->shippingCompany->id,
                'name' => $transaction->shippingCompany->name,
                'image' => $transaction->shippingCompany->image,
                'price' => $transaction->shippingCompany->price,
                'phone' => $transaction->shippingCompany->phone,
                'email' => $transaction->shippingCompany->email,
                'website' => $transaction->shippingCompany->website,
                'requires_address' => $transaction->shippingCompany->requires_address,
            ] : null,
            'shipping_package_size' => $transaction->shippingPackageSize ? [
                'id' => $transaction->shippingPackageSize->id,
                'name' => $transaction->shippingPackageSize->name,
                'dimensions' => $transaction->shippingPackageSize->dimensions,
                'price' => $transaction->shippingPackageSize->price,
                'is_active' => $transaction->shippingPackageSize->is_active,
                'sort_order' => $transaction->shippingPackageSize->sort_order,
            ] : null,
            'shipping_cost' => $transaction->shipping_cost,
            'manual_shipping_cost' => $transaction->manual_shipping_cost,
            'parcel_machine' => $transaction->parcelMachine ? [
                'id' => $transaction->parcelMachine->id,
                'name' => $transaction->parcelMachine->name,
                'address' => $transaction->parcelMachine->address,
                'city' => $transaction->parcelMachine->city,
                'zip' => $transaction->parcelMachine->zip,
                'x_coordinate' => $transaction->parcelMachine->x_coordinate,
                'y_coordinate' => $transaction->parcelMachine->y_coordinate,
                'is_active' => $transaction->parcelMachine->is_active,
            ] : null,
            'buyer_country' => $transaction->buyerCountry ? [
                'id' => $transaction->buyerCountry->id,
                'name' => $transaction->buyerCountry->name,
                'country_code' => $transaction->buyerCountry->country_code,
            ] : null,
            'shipping' => $transaction->shipping ? [
                'tracking_code' => $transaction->shipping->tracking_code,
                'website' => $transaction->shipping->website,
                'description' => $transaction->shipping->description,
                'receipt_path' => $transaction->shipping->receipt_path,
                'shipped_at' => $transaction->shipping->shipped_at?->format('Y-m-d H:i:s'),
                'delivered_at' => $transaction->shipping->delivered_at?->format('Y-m-d H:i:s'),
            ] : null,
            // Add feedbacks with subjects
            'feedbacks' => $transaction->feedbacks->map(function ($feedback) {
                return [
                    'id' => $feedback->id,
                    'rating' => $feedback->rating,
                    'comment' => $feedback->comment,
                    'subject' => $feedback->reviewSubject ? $feedback->reviewSubject->name : 'N/A',
                    'reviewer' => [
                        'id' => $feedback->reviewer->id,
                        'name' => $feedback->reviewer->name,
                        'avatar' => $feedback->reviewer->avatar ?? 'https://i.pravatar.cc/150?img=' . ($feedback->reviewer->id % 10),
                    ],
                    'reviewed_user' => [
                        'id' => $feedback->reviewedUser->id,
                        'name' => $feedback->reviewedUser->name,
                        'avatar' => $feedback->reviewedUser->avatar ?? 'https://i.pravatar.cc/150?img=' . ($feedback->reviewedUser->id % 10),
                    ],
                    'created_at' => $feedback->created_at->format('Y-m-d H:i'),
                ];
            }),
            // Add payment breakdown for buyers and sellers
            'paymentBreakdown' => $isBuyer ? \App\Services\CommissionService::calculatePaymentBreakdown($transaction, $user) :
                \App\Services\CommissionService::calculateSellerPaymentBreakdown($transaction, $user),
            // Add dispute information
            'dispute' => $transaction->dispute ? [
                'id' => $transaction->dispute->id,
                'status' => $transaction->dispute->status,
                'reason' => $transaction->dispute->reason,
                'previous_status' => $transaction->dispute->previous_status,
                'resolved' => $transaction->dispute->resolved,
                'created_at' => $transaction->dispute->created_at->format('Y-m-d H:i'),
                'initiated_by' => $transaction->dispute->initiated_by === $user->id ? 'me' : 'other_party',
            ] : null,
        ];
    }

    /**
     * Map transaction status from enum to frontend status
     */
    private function mapTransactionStatus($status, $transactionType = 'product')
    {
        if ($transactionType === 'service') {
            // Handle ServiceTransactionStatus enum values
            switch ($status) {
                case \App\ServiceTransactionStatus::PENDING->value:
                    return 'pending_join';
                case \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value:
                    return 'waiting_confirmation';
                case \App\ServiceTransactionStatus::ACCEPTED->value:
                    return 'waiting_payment';
                case \App\ServiceTransactionStatus::IN_PROGRESS->value:
                    return 'in_progress';
                case \App\ServiceTransactionStatus::COMPLETED->value:
                    return 'service_completed';
                case \App\ServiceTransactionStatus::SUCCESSFUL->value:
                    return 'successful';
                case \App\ServiceTransactionStatus::REJECTED->value:
                    return 'canceled';
                case \App\ServiceTransactionStatus::CANCELLED->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value:
                    return 'canceled';
                case \App\ServiceTransactionStatus::EXPIRED->value:
                    return 'expired';
                case \App\ServiceTransactionStatus::DISPUTE->value:
                    return 'dispute';
                case \App\ServiceTransactionStatus::REFUNDED->value:
                    return 'refunded';
                case \App\ServiceTransactionStatus::REPORTED->value:
                    return 'reported';
                default:
                    return 'pending_join';
            }
        } else {
            // Handle regular TransactionStatus enum values
            switch ($status) {
                case \App\TransactionStatus::PENDING->value:
                    return 'pending_join';
                case \App\TransactionStatus::WAITING_CONFIRMATION->value:
                    return 'waiting_confirmation';
                case \App\TransactionStatus::ACCEPTED->value:
                    return 'waiting_payment';
                case \App\TransactionStatus::COMPLETED->value:
                    return 'waiting_shipping'; // Payment completed, waiting for seller to ship
                case \App\TransactionStatus::CANCELLED->value:
                case \App\TransactionStatus::CANCELLED_BY_BUYER->value:
                case \App\TransactionStatus::CANCELLED_BY_SELLER->value:
                case \App\TransactionStatus::CANCELLED_BY_ADMIN->value:
                case \App\TransactionStatus::CANCELLED_BY_SYSTEM->value:
                    return 'canceled';
                case \App\TransactionStatus::SHIPPED->value:
                    return 'shipped';
                case \App\TransactionStatus::DELIVERED->value:
                    return 'delivered';
                case \App\TransactionStatus::EXPIRED->value:
                    return 'expired';
                case \App\TransactionStatus::DISPUTE->value:
                    return 'dispute';
                case \App\TransactionStatus::REFUNDED->value:
                    return 'refunded';
                case \App\TransactionStatus::REJECTED->value:
                    return 'canceled';
                default:
                    return 'pending_join';
            }
        }
    }

    /**
     * Reverse map transaction status from frontend string to database value
     */
    private function reverseMapTransactionStatus($status)
    {
        switch ($status) {
            case 'pending_join':
                return \App\TransactionStatus::PENDING->value;
            case 'waiting_confirmation':
                return \App\TransactionStatus::WAITING_CONFIRMATION->value;
            case 'waiting_payment':
                return \App\TransactionStatus::ACCEPTED->value;
            case 'waiting_shipping':
                return \App\TransactionStatus::COMPLETED->value;
            case 'shipped':
                return \App\TransactionStatus::SHIPPED->value;
            case 'delivered':
                return \App\TransactionStatus::DELIVERED->value;
            case 'canceled':
                return \App\TransactionStatus::CANCELLED->value;
            case 'expired':
                return \App\TransactionStatus::EXPIRED->value;
            case 'dispute':
                return \App\TransactionStatus::DISPUTE->value;
            case 'refunded':
                return \App\TransactionStatus::REFUNDED->value;
            default:
                return null;
        }
    }

    /**
     * Shorten URL for display
     */
    private function shortenUrl($url, $maxLength = 40)
    {
        if (strlen($url) <= $maxLength) {
            return $url;
        }

        $parsed = parse_url($url);
        $domain = $parsed['host'] ?? '';
        $path = $parsed['path'] ?? '';

        // Remove www. prefix for cleaner display
        $domain = preg_replace('/^www\./', '', $domain);

        // If domain alone is too long, truncate it
        if (strlen($domain) > $maxLength) {
            return substr($domain, 0, $maxLength - 3) . '...';
        }

        // Try to include some path if there's room
        $availableSpace = $maxLength - strlen($domain);
        if ($availableSpace > 5 && !empty($path)) { // Need at least 5 chars for meaningful path
            $shortenedPath = strlen($path) > $availableSpace - 3
                ? substr($path, 0, $availableSpace - 3) . '...'
                : $path;

            return $domain . $shortenedPath;
        }

        return $domain;
    }

    /**
     * Check if an email belongs to an existing active user.
     * Used when a user enters an email manually in the add buyer/seller modal.
     */
    public function checkEmail(Request $request)
    {
        $currentUser = Auth::user();

        if (!$currentUser) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        // Check if user can create transactions
        if (!$currentUser->canCreateTransaction()) {
            return $this->jsonMessage($currentUser, 'notEligibleToCreateTransactions', [], 403, false);
        }

        $email = $request->input('email');

        if (!$email) {
            return response()->json(['user' => null, 'exists' => false]);
        }

        // Search for active user with this email (excluding current user and admins)
        $user = User::where('email', $email)
            ->where('id', '!=', $currentUser->id)
            ->where('is_admin', false)
            ->first();

        if ($user) {
            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name(),
                    'username' => '@' . $user->username,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'verified' => $user->verified,
                ],
                'exists' => true,
            ]);
        }

        return response()->json(['user' => null, 'exists' => false]);
    }

    public function recentUsers(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->input('search');

        if (!$currentUser) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        try {
            // Get users that the current user has had transactions with recently
            $recentTransactionUserIds = \App\Models\Transaction::where(function ($query) use ($currentUser) {
                $query->where('buyer_id', $currentUser->id)
                    ->orWhere('seller_id', $currentUser->id);
            })
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($transaction) use ($currentUser) {
                    // Return the other party's user ID
                    return $transaction->buyer_id === $currentUser->id
                        ? $transaction->seller_id
                        : $transaction->buyer_id;
                })
                ->filter() // Remove null values
                ->unique()
                ->take(10) // Get top 10 recent transaction partners
                ->values();

            // If there's a search query, search all users
            if ($search && strlen($search) > 0) {
                $query = User::where('id', '!=', $currentUser->id)
                    ->where('is_admin', false)
                    ->where(function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('company_name', 'like', '%' . $search . '%')
                            ->orWhere('username', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%')
                            ->orWhereHas('phoneVerification', function ($phoneQ) use ($search) {
                                $hasPlus = strpos($search, '+') !== false;
                                if ($hasPlus) {
                                    $searchWithoutPlus = str_replace('+', '', $search);

                                    // Try to extract country code and phone number
                                    // For formats like +37212345, try to match country codes 1-4 digits
                                    $matched = false;
                                    for ($i = 1; $i <= 4 && !$matched; $i++) {
                                        $possibleCountryCode = substr($searchWithoutPlus, 0, $i);
                                        $possiblePhoneNumber = substr($searchWithoutPlus, $i);

                                        if (strlen($possiblePhoneNumber) >= 3) { // Minimum phone number length
                                            $phoneQ->orWhere(function ($subQ) use ($possibleCountryCode, $possiblePhoneNumber) {
                                                $subQ->where('country_code', $possibleCountryCode)
                                                    ->where('phone_number', 'like', '%' . $possiblePhoneNumber . '%');
                                            });
                                            $matched = true;
                                        }
                                    }

                                    // Also search for the full number without plus in both fields
                                    $phoneQ->orWhere('country_code', 'like', '%' . $searchWithoutPlus . '%')
                                        ->orWhere('phone_number', 'like', '%' . $searchWithoutPlus . '%');
                                } else {
                                    $phoneQ->where('phone_number', 'like', '%' . $search . '%');
                                }
                            });
                    });

                $users = $query->limit(10)->get();
            } else {
                // Only show recent transaction partners when no search
                $users = User::whereIn('id', $recentTransactionUserIds)
                    ->where('is_admin', false)
                    ->limit(10)
                    ->get();
            }

            $result = [];

            foreach ($users as $user) {
                $result[] = [
                    'id' => $user->id,
                    'name' => $user->name(),
                    'username' => '@' . $user->username,
                    'avatar' => $user->avatar ?? 'https://i.pravatar.cc/150?img=' . ($user->id % 10),
                    'verified' => $user->verified ?? false,
                ];
            }

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Error fetching recent users: ' . $e->getMessage());

            return response()->json(['error' => 'Error fetching users'], 500);
        }
    }

    public function getAddresses($role, $partiesId)
    {
        // For transactions, we allow both verified and unverified addresses
        // since address verification is not required for transaction delivery
        if ($role === 'buyer') {
            $addresses = Address::where('user_id', $partiesId)->get();
        } else {
            // Seller can only view buyer's addresses, not create new ones
            $addresses = Address::where('user_id', $partiesId)->get();
        }

        return response()->json([
            'addresses' => $addresses ?? [],
        ]);
    }

    /**
     * Get all shipping providers
     */
    public function getShippingProviders()
    {
        $shippingProviders = ShippingCompany::where('is_active', true)->ordered()->with('packageSizes')->get()->map(function ($provider) {
            return [
                'id' => $provider->id,
                'name' => $provider->name,
                'logo_url' => $provider->logo_url,
                'price' => $provider->price,
                'phone' => $provider->phone,
                'email' => $provider->email,
                'website' => $provider->website,
                'description' => $provider->description,
                'package_sizes' => $provider->packageSizes->map(function ($size) {
                    return [
                        'id' => $size->id,
                        'name' => $size->name,
                        'dimensions' => $size->dimensions,
                        'price' => $size->price,
                        'is_active' => $size->is_active,
                        'sort_order' => $size->sort_order,
                    ];
                }),
            ];
        });

        return response()->json([
            'shippingProviders' => $shippingProviders,
        ]);
    }

    /**
     * Get package sizes for a specific shipping provider
     */
    public function getPackageSizes($providerId)
    {
        $packageSizes = \App\Models\ShippingPackageSize::where('shipping_company_id', $providerId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function ($size) {
                return [
                    'id' => $size->id,
                    'name' => $size->name,
                    'dimensions' => $size->dimensions,
                    'price' => $size->price,
                    'is_active' => $size->is_active,
                    'sort_order' => $size->sort_order,
                ];
            });

        return response()->json([
            'packageSizes' => $packageSizes,
        ]);
    }

    /**
     * Handle shipping submission by seller
     */
    public function ship($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with([
                'product',
                'buyer',
                'seller',
                'shippingCompany',
            ])->where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is the seller
            if ($transaction->seller_id !== $user->id) {
                $errorMessage = 'Only the seller can submit shipping details for this transaction.';

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $errorMessage], 403)
                    : back()->withErrors(['general' => $errorMessage]);
            }

            // Check if transaction is in the right status (waiting for shipping)
            if ($transaction->status !== \App\TransactionStatus::COMPLETED->value) {
                $errorMessage = 'Transaction is not in a shippable state.';

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $errorMessage], 400)
                    : back()->withErrors(['general' => $errorMessage]);
            }

            // Validate the request
            $validated = $request->validate([
                'trackingCode' => 'required|string|max:255',
                'website' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'receipt' => 'required|file|image|max:5120', // 5MB max
            ]);

            // Handle file upload
            $receiptPath = null;
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('shipping-receipts', 'hetzner');
            }

            // Create shipping record
            $transaction->shipping()->create([
                'tracking_code' => $validated['trackingCode'],
                'website' => $validated['website'],
                'description' => $validated['description'],
                'receipt_path' => $receiptPath,
                'shipped_at' => now(),
            ]);

            // Update transaction status
            $transaction->update([
                'status' => \App\TransactionStatus::SHIPPED->value,
            ]);

            // Record shipping in history
            TransactionHistoryService::recordShippingStarted($transaction, $user, $request);

            // Send notification to buyer that item has been shipped
            $buyer = $transaction->buyer;
            $this->createShippingNotification($buyer, $transaction);

            // Send email notification to buyer
            try {
                Mail::to($buyer->email)->send(new \App\Mail\ShippingNotificationMail(
                    $transaction,
                    $buyer,
                    $user
                ));
            } catch (\Exception $e) {
                Log::error('Failed to send shipping notification email', [
                    'buyer_id' => $buyer->id,
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                ]);
            }

            $successMessage = 'Shipping details submitted successfully.';

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $successMessage, 'transaction' => $transaction])
                : back()->with('success', $successMessage);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'errors' => $e->errors()], 422)
                : back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Shipping submission failed: ' . $e->getMessage());
            $errorMessage = 'An error occurred while submitting shipping details.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errorMessage], 500)
                : back()->withErrors(['general' => $errorMessage]);
        }
    }

    /**
     * Handle delivery confirmation by buyer
     */
    public function confirmDelivery($referenceCode, Request $request)
    {
        try {
            $user = Auth::user();
            $transaction = \App\Models\Transaction::with([
                'product',
                'buyer',
                'seller',
                'shipping',
            ])->where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is the buyer
            if ($transaction->buyer_id !== $user->id) {
                $errorMessage = 'Only the buyer can confirm delivery for this transaction.';

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $errorMessage], 403)
                    : back()->withErrors(['general' => $errorMessage]);
            }

            // Check if transaction is in the right status (shipped)
            if ($transaction->status !== \App\TransactionStatus::SHIPPED->value) {
                $errorMessage = 'Transaction is not in a deliverable state.';

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $errorMessage], 400)
                    : back()->withErrors(['general' => $errorMessage]);
            }

            // Handle delivery image upload if provided
            $deliveryImagePath = null;
            if ($request->hasFile('delivery_image')) {
                $file = $request->file('delivery_image');

                // Validate file
                $request->validate([
                    'delivery_image' => 'image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
                ]);

                // Store the file
                $deliveryImagePath = $file->store('delivery-images', 'hetzner');
            }

            // Update transaction status to delivered
            $transaction->update([
                'status' => \App\TransactionStatus::DELIVERED->value,
            ]);

            // Record delivery confirmation in history
            TransactionHistoryService::recordDeliveryConfirmed($transaction, $user, $request);

            // Update shipping record with delivered_at timestamp and delivery image
            if ($transaction->shipping) {
                $updateData = [
                    'delivered_at' => now(),
                ];

                if ($deliveryImagePath) {
                    $updateData['delivery_image_path'] = $deliveryImagePath;
                }

                $transaction->shipping->update($updateData);
            }

            // Send notifications to both parties
            $seller = $transaction->seller;
            $buyer = $transaction->buyer;

            // Send delivery confirmation notification to seller
            // $this->createDeliveryConfirmationNotification($seller, $transaction);

            // Send review request notifications to both parties
            $this->createBuyerReviewRequestNotification($buyer, $transaction);
            $this->createSellerReviewRequestNotification($seller, $transaction);

            // Credit seller's wallet and send notification
            $sellerPayout = CommissionService::calculateSellerPayout($transaction);
            $sellerAmount = $sellerPayout['sellerReceives'];

            // Calculate seller commission for display
            $sellerCommission = CommissionService::calculateSellerCommission($transaction->product->price);

            // Credit seller's wallet
            $sellerBalanceBefore = $seller->balance ?? 0;
            $seller->balance = $sellerBalanceBefore + $sellerAmount;
            $seller->save();

            // Create wallet transaction record for seller
            $sellerWalletTransaction = WalletTransaction::create([
                'user_id' => $seller->id,
                'type' => 'payment_received',
                'amount' => $sellerAmount, // Positive for seller (addition)
                'balance_before' => $sellerBalanceBefore,
                'balance_after' => $seller->balance,
                'status' => 'completed',
                'description' => 'Payment received for transaction #' . $transaction->reference_code . ' - ' . $transaction->product->title,
                'related_transaction_id' => $transaction->id,
                'metadata' => [
                    'seller_payout' => $sellerPayout,
                    'buyer_name' => $buyer->name(),
                    'shipping_paid_by' => $transaction->shipping_cost_on,
                    'seller_commission_deducted' => $sellerCommission,
                ],
                'processed_at' => now(),
            ]);

            // Generate seller receipt
            $sellerReceipt = TransactionReceipt::create([
                'user_id' => $seller->id,
                'transaction_id' => $transaction->id,
                'wallet_transaction_id' => $sellerWalletTransaction->id,
                'amount' => $sellerAmount,
                'receipt_number' => TransactionReceipt::generateReceiptNumber(),
                'payment_method' => 'transaction_completion',
                'generated_at' => now(),
                'sent_at' => now(),
                'metadata' => [
                    'seller_payout' => $sellerPayout,
                    'buyer_name' => $buyer->name(),
                    'seller_name' => $seller->name(),
                    'product_title' => $transaction->product->title,
                    'product_price' => $sellerPayout['productPrice'],
                    'shipping_cost' => $sellerPayout['shippingCost'],
                    'shipping_paid_by' => $sellerPayout['shippingPaidBy'],
                    'seller_commission_deducted' => $sellerCommission,
                    'transaction_type' => 'seller_payout',
                ],
            ]);

            // Send receipt email to seller
            try {
                Mail::to($seller->email)->send(new \App\Mail\SellerReceiptMail($sellerReceipt));
            } catch (\Exception $e) {
                \Log::error('Failed to send seller receipt email', [
                    'user_id' => $seller->id,
                    'receipt_number' => $sellerReceipt->receipt_number,
                    'error' => $e->getMessage(),
                ]);
            }

            // Send wallet credit notification to seller with commission info
            $this->createWalletCreditNotification($seller, $transaction, $sellerAmount, $sellerCommission);

            $successMessage = 'Delivery confirmed successfully.';

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $successMessage, 'transaction' => $transaction])
                : back()->with('success', $successMessage);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'errors' => $e->errors()], 422)
                : back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Delivery confirmation failed: ' . $e->getMessage());
            $errorMessage = 'An error occurred while confirming delivery.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $errorMessage], 500)
                : back()->withErrors(['general' => $errorMessage]);
        }
    }

    /**
     * API endpoint to get transactions with search and filter support
     */
    public function apiIndex(Request $request)
    {
        $user = Auth::user();

        $query = \App\Models\Transaction::with([
            'product.category',
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'creator.phoneVerification',
            'shippingCompany',
            'shippingPackageSize',
            'shipping',
            'deliveryDetails.shippingCompany',
            'dispute',
        ])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            });

        // Apply search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                })
                    ->orWhereHas('buyer', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('seller', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhere('reference_code', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $statusValue = $this->reverseMapTransactionStatus($request->get('status'));
            if ($statusValue !== null) {
                $query->where('status', $statusValue);
            }
        }

        // Apply type filter
        if ($request->filled('type')) {
            $type = $request->get('type');
            if ($type === 'buyer') {
                $query->where('buyer_id', $user->id);
            } elseif ($type === 'seller') {
                $query->where('seller_id', $user->id);
            }
        }

        // Apply date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        // Order by latest first
        $query->orderBy('created_at', 'desc');

        // Paginate
        $perPage = $request->get('per_page', 10);
        $transactions = $query->paginate($perPage);

        // Format transactions for frontend
        $formattedTransactions = $transactions->getCollection()->map(function ($transaction) use ($user) {
            return $this->formatTransactionForFrontend($transaction, $user);
        });

        return response()->json([
            'data' => $formattedTransactions,
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'per_page' => $transactions->perPage(),
            'total' => $transactions->total(),
            'from' => $transactions->firstItem(),
            'to' => $transactions->lastItem(),
        ]);
    }

    /**
     * API endpoint to get a single transaction
     */
    public function apiShow($referenceCode)
    {
        $user = Auth::user();

        $transaction = \App\Models\Transaction::with([
            'product.category',
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'creator.phoneVerification',
            'shippingCompany',
            'shippingPackageSize',
            'shipping',
            'deliveryDetails.shippingCompany',
            'parcelMachine',
            'buyerCountry',
            'dispute',
        ])->where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return response()->json([
                'error' => 'Unauthorized access to transaction',
            ], 403);
        }

        return response()->json([
            'transaction' => $this->formatTransactionForFrontend($transaction, $user),
        ]);
    }

    public function getHistory($referenceCode)
    {
        try {
            $transaction = \App\Models\Transaction::where('reference_code', $referenceCode)->first();

            if (!$transaction) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            $user = Auth::user();

            // Check if user is part of this transaction
            if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $history = $transaction->history()
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($item) use ($user) {
                    return [
                        'id' => $item->id,
                        'action' => $item->action,
                        'description' => $item->getLocalizedDescription($user->locale ?? 'en'),
                        'user_name' => $item->user_name,
                        // 'ip_address' => $item->ip_address,
                        // 'status_change_description' => $item->status_change_description,
                        'created_at' => $item->created_at->toISOString(),
                        'metadata' => $item->metadata,
                    ];
                });

            return response()->json([
                'success' => true,
                'history' => $history,
            ]);
        } catch (Exception $e) {
            Log::error('Error in getHistory: ' . $e->getMessage());

            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Download transaction file
     */
    public function downloadFile($path)
    {
        $user = Auth::user();

        // Decode the path
        $decodedPath = urldecode($path);

        // Check if file exists - determine disk based on path
        $disk = $this->getDiskForPath($decodedPath);
        if (!Storage::disk($disk)->exists($decodedPath)) {
            abort(404, 'File not found');
        }

        // Check if user has access to this file by checking if they're part of any transaction
        // that has this file in its description
        $transactions = \App\Models\Transaction::where(function ($query) use ($user) {
            $query->where('buyer_id', $user->id)
                ->orWhere('seller_id', $user->id);
        })->get();

        $hasAccess = false;
        foreach ($transactions as $transaction) {
            if ($transaction->product && $transaction->product->description) {
                try {
                    $filesMatch = preg_match('/Files: (\[.*\])/', $transaction->product->description, $matches);
                    if ($filesMatch) {
                        $files = json_decode($matches[1], true);
                        foreach ($files as $file) {
                            if ($file['path'] === $decodedPath) {
                                $hasAccess = true;
                                break 2;
                            }
                        }
                    }
                } catch (Exception $e) {
                    continue;
                }
            }
        }

        if (!$hasAccess) {
            abort(403, 'Unauthorized access to file');
        }

        // Return the file
        return response()->download(Storage::disk($disk)->path($decodedPath));
    }

    /**
     * Serve transaction file for preview (especially images)
     */
    public function getTransactionFile($filePath)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Authentication required');
        }

        // Decode the file path
        $decodedPath = urldecode($filePath);

        // Reconstruct the full path since we're now receiving just the filename
        $fullPath = 'transaction-files/' . $decodedPath;

        // Security check: ensure the path is within transaction-files directory
        if (!str_starts_with($fullPath, 'transaction-files/')) {
            abort(403, 'Access denied');
        }

        // Check if file exists - determine disk based on path
        $disk = $this->getDiskForPath($fullPath);
        if (!Storage::disk($disk)->exists($fullPath)) {
            abort(404, 'File not found');
        }

        // Check if user has access to this file by checking if they're part of any transaction
        // that has this file in its description
        $transactions = \App\Models\Transaction::where(function ($query) use ($user) {
            $query->where('buyer_id', $user->id)
                ->orWhere('seller_id', $user->id);
        })->get();

        $hasAccess = false;
        foreach ($transactions as $transaction) {
            if ($transaction->product && $transaction->product->description) {
                try {
                    $filesMatch = preg_match('/Files: (\[.*\])/', $transaction->product->description, $matches);
                    if ($filesMatch) {
                        $files = json_decode($matches[1], true);
                        foreach ($files as $file) {
                            // Normalize the path by replacing escaped slashes with regular slashes
                            $normalizedPath = str_replace('\\/', '/', $file['path']);
                            if ($normalizedPath === $fullPath) {
                                // Check if user is part of this transaction or if it's a public transaction they can potentially join
                                $isPartOfTransaction = ($transaction->buyer_id === $user->id || $transaction->seller_id === $user->id);
                                $canViewPublicTransaction = ($transaction->type === 'public' &&
                                    ($transaction->buyer_id === null || $transaction->seller_id === null));

                                if ($isPartOfTransaction || $canViewPublicTransaction) {
                                    $hasAccess = true;
                                    break 2;
                                }
                            }
                        }
                    }
                } catch (Exception $e) {
                    continue;
                }
            }
        }

        if (!$hasAccess) {
            abort(403, 'Unauthorized access to file');
        }

        // Check if this is a download request
        $isDownload = request()->has('download') && request()->get('download') === '1';

        // For S3 disks, we need to handle file serving differently
        if ($disk === 'hetzner') {
            // Get file info from S3
            $mimeType = Storage::disk($disk)->mimeType($fullPath);

            // For images, return as image response with caching (unless it's a download request)
            if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                // Stream the file content directly from S3
                $fileStream = Storage::disk($disk)->readStream($fullPath);

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600',
                ]);
            }

            // For other files or download requests, return as download
            $fileName = basename($fullPath);
            $fileStream = Storage::disk($disk)->readStream($fullPath);

            return response()->stream(function () use ($fileStream) {
                fpassthru($fileStream);
                fclose($fileStream);
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } else {
            // For local disks, use the original method
            $localFullPath = Storage::disk($disk)->path($fullPath);
            $fileInfo = pathinfo($localFullPath);
            $mimeType = mime_content_type($localFullPath);

            // For images, return as image response with caching (unless it's a download request)
            if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                return response()->file($localFullPath, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600',
                ]);
            }

            // For other files or download requests, return as download
            return response()->download($localFullPath);
        }
    }

    public function downloadInvoice($invoiceNumber)
    {
        try {
            $user = Auth::user();

            // Find the invoice
            $invoice = TransactionInvoice::where('invoice_number', $invoiceNumber)
                ->where('user_id', $user->id)
                ->with(['transaction', 'user'])
                ->first();

            if (!$invoice) {
                abort(404, 'Invoice not found');
            }

            // Generate PDF
            $pdfPath = \App\Services\InvoicePdfService::generateTransactionInvoicePdf($invoice);

            if (!$pdfPath || !Storage::exists($pdfPath)) {
                abort(500, 'Failed to generate invoice PDF');
            }

            // Return file download response
            return response()->download(
                Storage::path($pdfPath),
                'transaction-invoice-' . $invoice->invoice_number . '.pdf',
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="transaction-invoice-' . $invoice->invoice_number . '.pdf"',
                ]
            );

        } catch (\Exception $e) {
            Log::error('Invoice download failed: ' . $e->getMessage());
            abort(500, 'Failed to download invoice');
        }
    }

    public function downloadReceipt($receiptNumber)
    {
        try {
            $user = Auth::user();

            // Find the receipt
            $receipt = TransactionReceipt::where('receipt_number', $receiptNumber)
                ->where('user_id', $user->id)
                ->with(['transaction', 'walletTransaction'])
                ->first();

            if (!$receipt) {
                abort(404, 'Receipt not found');
            }

            // Generate PDF
            $pdfPath = \App\Services\InvoicePdfService::generateTransactionReceiptPdf($receipt);

            if (!$pdfPath || !Storage::exists($pdfPath)) {
                abort(500, 'Failed to generate receipt PDF');
            }

            // Return file download response
            return response()->download(
                Storage::path($pdfPath),
                'transaction-receipt-' . $receipt->receipt_number . '.pdf',
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="transaction-receipt-' . $receipt->receipt_number . '.pdf"',
                ]
            );

        } catch (\Exception $e) {
            Log::error('Receipt download failed: ' . $e->getMessage());
            abort(500, 'Failed to download receipt');
        }
    }

    public function createFromLanding(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'role' => 'required|string|in:buyer,seller',
        ]);

        if (!auth()->check()) {
            // Store input in session
            session()->put('saved_form_data', $request->only(['name', 'price', 'role']));

            return redirect()->route('login');
        }

        // User is authenticated
        return redirect()->route('transaction.create')->with('form_data', $request->only(['name', 'price', 'role']));
    }

    /**
     * Determine the appropriate storage disk based on file path
     */
    private function getDiskForPath($path)
    {
        if (str_starts_with($path, 'transaction-files/') ||
            str_starts_with($path, 'chat-files/') ||
            str_starts_with($path, 'delivery-images/') ||
            str_starts_with($path, 'shipping-receipts/')) {
            return 'hetzner';
        }

        // Default to local private disk for other files
        return 'private';
    }

    /**
     * Serve shipping receipt image for display
     * This method handles both S3 and local storage
     */
    public function getShippingReceipt($filePath)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                abort(401, 'Unauthorized');
            }

            // Decode the file path
            $decodedPath = urldecode($filePath);

            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($decodedPath);

            // Check if file exists
            if (!Storage::disk($disk)->exists($decodedPath)) {
                abort(404, 'Shipping receipt not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';

            // Get file info
            $mimeType = Storage::disk($disk)->mimeType($decodedPath);

            // For S3 disks, stream the file content
            if ($disk === 'hetzner') {
                $fileStream = Storage::disk($disk)->readStream($decodedPath);

                // If it's a download request, add download headers
                $headers = [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600',
                ];

                if ($isDownload) {
                    $fileName = basename($decodedPath);
                    $headers['Content-Disposition'] = 'attachment; filename="' . $fileName . '"';
                }

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, $headers);
            } else {
                // For local disks, use the original method
                $fullPath = Storage::disk($disk)->path($decodedPath);

                if ($isDownload) {
                    return response()->download($fullPath);
                } else {
                    return response()->file($fullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600',
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to serve shipping receipt: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            abort(500, 'Failed to serve shipping receipt');
        }
    }

    /**
     * Admin method to serve transaction files (no authentication required)
     */
    public function getTransactionFileAdmin($filePath)
    {
        try {
            // Reconstruct the full path since we're now receiving just the filename
            $fullPath = 'transaction-files/' . urldecode($filePath);

            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($fullPath);

            // Check if file exists
            if (!Storage::disk($disk)->exists($fullPath)) {
                abort(404, 'File not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';

            // For S3 disks, we need to handle file serving differently
            if ($disk === 'hetzner') {
                // Get file info from S3
                $mimeType = Storage::disk($disk)->mimeType($fullPath);

                // For images, return as image response with caching (unless it's a download request)
                if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                    // Stream the file content directly from S3
                    $fileStream = Storage::disk($disk)->readStream($fullPath);

                    return response()->stream(function () use ($fileStream) {
                        fpassthru($fileStream);
                        fclose($fileStream);
                    }, 200, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600',
                    ]);
                }

                // For other files or download requests, return as download
                $fileName = basename($fullPath);
                $fileStream = Storage::disk($disk)->readStream($fullPath);

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                ]);
            } else {
                // For local disks, use the original method
                $localFullPath = Storage::disk($disk)->path($fullPath);
                $fileInfo = pathinfo($localFullPath);
                $mimeType = mime_content_type($localFullPath);

                // For images, return as image response with caching (unless it's a download request)
                if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                    return response()->file($localFullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600',
                    ]);
                }

                // For other files or download requests, return as download
                return response()->download($localFullPath);
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve transaction file: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            abort(500, 'Failed to serve file');
        }
    }

    /**
     * Admin method to serve shipping receipts (no authentication required)
     */
    public function getShippingReceiptAdmin($filePath)
    {
        try {
            // Decode the file path
            $decodedPath = urldecode($filePath);

            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($decodedPath);

            // Check if file exists
            if (!Storage::disk($disk)->exists($decodedPath)) {
                abort(404, 'Shipping receipt not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';

            // Get file info
            $mimeType = Storage::disk($disk)->mimeType($decodedPath);

            // For S3 disks, stream the file content
            if ($disk === 'hetzner') {
                $fileStream = Storage::disk($disk)->readStream($decodedPath);

                // If it's a download request, add download headers
                $headers = [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600',
                ];

                if ($isDownload) {
                    $fileName = basename($decodedPath);
                    $headers['Content-Disposition'] = 'attachment; filename="' . $fileName . '"';
                }

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, $headers);
            } else {
                // For local disks, use the original method
                $fullPath = Storage::disk($disk)->path($decodedPath);

                if ($isDownload) {
                    return response()->download($fullPath);
                } else {
                    return response()->file($fullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600',
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve shipping receipt: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            abort(500, 'Failed to serve shipping receipt');
        }
    }

    public function initiatePayment(Request $request)
    {
        Log::info('initiating transaction payment');

        try {
            $user = Auth::user();

            $validatedData = $request->validate(
                [
                    'amount' => 'required|numeric|min:1|max:10000',
                ]
            );

            Log::info('initiating transaction payment for user ' . $user->username);
            $everyPayService = new EveryPayService;
            $result = $everyPayService->initiateOneOffPayment($validatedData['amount']);

            if (!$result['success']) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => $result['error'],
                    ],
                    400
                );
            }

            // Store payment record
            $payment = EveryPayPayment::create([
                'user_id' => $user->id,
                'payment_reference' => $result['data']['payment_reference'],
                'order_reference' => $result['data']['order_reference'],
                'amount' => $validatedData['amount'],
                'currency' => 'EUR',
                'payment_state' => $result['data']['payment_state'],
                'payment_data' => $result['data'],
                'payment_created_at' => $result['data']['payment_created_at'],
            ]);

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'paymentInitiatedSuccessfully'),
                'payment_reference' => $result['data']['payment_reference'],
                'redirect_url' => $result['redirect_url'],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'validationFailed'),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('EveryPay payment initiation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'failedToInitiatePayment'),
            ], 500);
        }
    }

    public function transactionPaymentCallback(Request $request)
    {
        try {
            $everyPayService = new EveryPayService;

            $result = $everyPayService->processCallback($request->all());

            if (!$result['success']) {
                Log::error('EveryPay transaction payment callback processing failed', [
                    'error' => $result['error'],
                    'callback_data' => $request->all(),
                ]);

                return response()->json(['success' => false, 'error' => $result['error']], 400);
            }

            // Find and update payment record
            $payment = EveryPayPayment::where('payment_reference', $result['payment_reference'])
                ->where('payment_type', 'transaction_payment')
                ->with(['transaction.product', 'transaction.seller', 'user'])
                ->first();

            if (!$payment) {
                Log::error('Transaction payment not found', [
                    'payment_reference' => $result['payment_reference'],
                ]);

                return response()->json(['success' => false, 'error' => 'Payment not found'], 404);
            }

            $payment->update([
                'payment_state' => $result['payment_state'],
                'event_name' => $result['event_name'],
                'callback_data' => $request->all(),
                'processed_at' => now(),
            ]);

            // If payment is completed, process transaction payment
            if ($result['payment_state'] === 'completed' || $result['payment_state'] === 'settled') {
                DB::transaction(function () use ($payment, $request) {
                    $transaction = $payment->transaction;
                    $user = $payment->user;
                    $seller = $transaction->seller;

                    // Calculate payment breakdown
                    $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $user);
                    $commission = $paymentBreakdown['buyerCommission'];

                    // Create buyer's wallet transaction record
                    $baseAmount = $payment->amount; // This is the base amount without fee
                    $buyerWalletTransaction = WalletTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'transaction_payment',
                        'amount' => -$baseAmount, // Negative for buyer (deduction)
                        'balance_before' => $user->balance ?? 0,
                        'balance_after' => ($user->balance ?? 0) - $baseAmount,
                        'status' => 'completed',
                        'description' => 'Payment for transaction #' . $transaction->reference_code . ' - ' . $transaction->product->title,
                        'related_transaction_id' => $transaction->id,
                        'metadata' => [
                            'payment_breakdown' => $paymentBreakdown,
                            'payment_method' => 'Online Banking',
                            'commission_deducted' => $commission,
                            'payment_reference' => $payment->payment_reference,
                            'base_amount' => $baseAmount,
                            'fee' => $payment->metadata['fee'] ?? 0,
                            'total_paid' => $payment->metadata['total_amount'] ?? $baseAmount,
                        ],
                        'processed_at' => now(),
                    ]);

                    // Generate transaction receipt
                    $receipt = TransactionReceipt::create([
                        'user_id' => $user->id,
                        'transaction_id' => $transaction->id,
                        'wallet_transaction_id' => $buyerWalletTransaction->id,
                        'amount' => $baseAmount,
                        'receipt_number' => TransactionReceipt::generateReceiptNumber(),
                        'payment_method' => 'Online Banking',
                        'generated_at' => now(),
                        'sent_at' => now(),
                        'metadata' => [
                            'payment_breakdown' => $paymentBreakdown,
                            'buyer_name' => $user->name(),
                            'seller_name' => $seller->name(),
                            'product_title' => $transaction->product->title,
                            'commission_deducted' => $commission,
                            'payment_reference' => $payment->payment_reference,
                            'base_amount' => $baseAmount,
                            'fee' => $payment->metadata['fee'] ?? 0,
                            'total_paid' => $payment->metadata['total_amount'] ?? $baseAmount,
                        ],
                    ]);

                    // Send receipt email to buyer
                    try {
                        Mail::to($user->email)->send(new TransactionReceiptMail($receipt));
                    } catch (\Exception $e) {
                        Log::error('Failed to send transaction receipt email', [
                            'user_id' => $user->id,
                            'receipt_number' => $receipt->receipt_number,
                            'error' => $e->getMessage(),
                        ]);
                    }

                    // Send payment notification email to seller
                    try {
                        Mail::to($seller->email)->send(new \App\Mail\SellerPaymentNotificationMail(
                            $transaction,
                            $user,
                            $seller,
                            $paymentBreakdown
                        ));
                    } catch (\Exception $e) {
                        Log::error('Failed to send seller payment notification email', [
                            'seller_id' => $seller->id,
                            'transaction_id' => $transaction->id,
                            'error' => $e->getMessage(),
                        ]);
                    }

                    // Update transaction status based on transaction type
                    if ($transaction->isServiceTransaction()) {
                        // For service transactions, set to ACCEPTED (payment completed, waiting for service start)
                        $transaction->update([
                            'status' => \App\ServiceTransactionStatus::ACCEPTED->value,
                            'payment_completed_at' => now(),
                        ]);
                    } else {
                        // For product transactions, set to COMPLETED (payment successful, waiting for seller to ship)
                        $transaction->update([
                            'status' => \App\TransactionStatus::COMPLETED->value,
                            'payment_completed_at' => now(),
                        ]);
                    }

                    // Record payment completion in history
                    TransactionHistoryService::recordPaymentCompleted($transaction, $user, $request);

                    // Record discount code usage if a discount was applied
                    if (isset($paymentBreakdown['currentUserDiscount']) &&
                        $paymentBreakdown['currentUserDiscount']['type'] === 'code' &&
                        $paymentBreakdown['currentUserDiscount']['discount_code']) {

                        $discountCode = $paymentBreakdown['currentUserDiscount']['discount_code'];
                        $originalCommission = $paymentBreakdown['originalBuyerCommission'];
                        $finalCommission = $paymentBreakdown['buyerCommission'];
                        $discountAmount = $originalCommission - $finalCommission;

                        // Create discount code usage record
                        \App\Models\DiscountCodeUsage::create([
                            'discount_code_id' => $discountCode['id'],
                            'user_id' => $user->id,
                            'transaction_id' => $transaction->id,
                            'discount_amount' => $discountAmount,
                            'original_amount' => $originalCommission,
                            'final_amount' => $finalCommission,
                            'used_at' => now(),
                            'metadata' => [
                                'payment_breakdown' => $paymentBreakdown,
                                'discount_code_details' => $discountCode,
                                'transaction_reference' => $transaction->reference_code,
                                'payment_reference' => $payment->payment_reference,
                            ],
                        ]);

                        // Increment usage count for count-based discount codes
                        if ($discountCode['type'] === 'count_based') {
                            $discountCodeModel = \App\Models\DiscountCode::find($discountCode['id']);
                            if ($discountCodeModel) {
                                $discountCodeModel->increment('current_usage_count');
                            }
                        }
                    }

                    // Send notifications to both parties
                    $this->createPaymentReceivedNotification($seller, $transaction, $paymentBreakdown);
                });
            }

            return Inertia::render('Wallet/EveryPaySuccess', [
                'payment' => [
                    'reference' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'status' => $payment->payment_state,
                    'created_at' => $payment->created_at,
                    'type' => 'transaction_payment',
                    'transaction' => [
                        'reference_code' => $payment->transaction->reference_code,
                        'product_title' => $payment->transaction->product->title,
                    ],
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('EveryPay transaction payment callback exception', [
                'error' => $e->getMessage(),
                'callback_data' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['success' => false, 'error' => 'Callback processing failed'], 500);
        }
    }

    public function onlineBankingPaymentCallback(Request $request)
    {
        try {
            $everyPayService = new EveryPayService;

            $result = $everyPayService->processCallback($request->all());

            if (!$result['success']) {
                Log::error('EveryPay callback processing failed', [
                    'error' => $result['error'],
                    'callback_data' => $request->all(),
                ]);

                return response()->json(['success' => false, 'error' => $result['error']], 400);
            }

            // Find and update payment record
            $payment = EveryPayPayment::where('payment_reference', $result['payment_reference'])->first();

            if ($payment) {
                $payment->update([
                    'payment_state' => $result['payment_state'],
                    'event_name' => $result['event_name'],
                    'callback_data' => $request->all(),
                    'processed_at' => now(),
                ]);

                // If payment is completed, update user balance
                if ($result['payment_state'] === 'completed' || $result['payment_state'] === 'settled') {

                    // TODO: transaction payment success implementation
                }
            }

            // Redirect based on payment status
            if ($result['payment_state'] === 'completed' || $result['payment_state'] === 'settled') {
                return Inertia::render('Wallet/EveryPaySuccess', [
                    'payment' => [
                        'reference' => $payment->payment_reference,
                        'amount' => $payment->amount,
                        'status' => $payment->payment_state,
                        'created_at' => $payment->created_at,
                        'type' => 'transaction_payment',
                        'transaction' => $payment->transaction ? [
                            'reference_code' => $payment->transaction->reference_code,
                            'product_title' => $payment->transaction->product_title,
                        ] : null,
                    ],
                ]);
            } else {
                // Payment failed, cancelled, or other non-success status
                return Inertia::render('Wallet/EveryPayFailure', [
                    'payment' => [
                        'reference' => $payment->payment_reference,
                        'amount' => $payment->amount,
                        'status' => $payment->payment_state,
                        'created_at' => $payment->created_at,
                        'type' => 'transaction_payment',
                        'transaction' => $payment->transaction ? [
                            'reference_code' => $payment->transaction->reference_code,
                            'product_title' => $payment->transaction->product_title,
                        ] : null,
                    ],
                ]);
            }

        } catch (\Exception $e) {
            Log::error('EveryPay callback exception', [
                'error' => $e->getMessage(),
                'callback_data' => $request->all(),
            ]);

            return response()->json(['success' => false, 'error' => 'Callback processing failed'], 500);
        }
    }

    /**
     * Handle EveryPay transaction payment success redirect
     */
    public function transactionPaymentSuccess(Request $request, $payment_reference)
    {
        try {
            $payment = EveryPayPayment::where('payment_reference', $payment_reference)->first();

            if (!$payment) {
                return redirect()->route('transaction.index')->withErrors(['error' => 'Payment not found']);
            }

            $user = Auth::user();

            if ($payment->user_id !== $user->id) {
                return redirect()->route('transaction.index')->withErrors(['error' => 'Unauthorized access']);
            }

            return Inertia::render('Wallet/EveryPaySuccess', [
                'payment' => [
                    'reference' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'status' => $payment->payment_state,
                    'created_at' => $payment->created_at,
                    'type' => 'transaction_payment',
                    'transaction' => $payment->transaction ? [
                        'reference_code' => $payment->transaction->reference_code,
                        'product_title' => $payment->transaction->product_title,
                    ] : null,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('EveryPay transaction payment success page error', [
                'payment_reference' => $payment_reference,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('transaction.index')->withErrors(['error' => 'An error occurred']);
        }
    }

    /**
     * Handle EveryPay transaction payment failure redirect
     */
    public function transactionPaymentFailure(Request $request, $payment_reference)
    {
        try {
            $payment = EveryPayPayment::where('payment_reference', $payment_reference)->first();

            if (!$payment) {
                return redirect()->route('transaction.index')->withErrors(['error' => 'Payment not found']);
            }

            $user = Auth::user();

            if ($payment->user_id !== $user->id) {
                return redirect()->route('transaction.index')->withErrors(['error' => 'Unauthorized access']);
            }

            return Inertia::render('Wallet/EveryPayFailure', [
                'payment' => [
                    'reference' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'status' => $payment->payment_state,
                    'created_at' => $payment->created_at,
                    'type' => 'transaction_payment',
                    'transaction' => $payment->transaction ? [
                        'reference_code' => $payment->transaction->reference_code,
                        'product_title' => $payment->transaction->product_title,
                    ] : null,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('EveryPay transaction payment failure page error', [
                'payment_reference' => $payment_reference,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('transaction.index')->withErrors(['error' => 'An error occurred']);
        }
    }

    /**
     * Mark service as completed by service provider
     */
    public function markServiceCompleted(Request $request, $id)
    {
        try {
            $transaction = \App\Models\Transaction::findOrFail($id);
            $user = Auth::user();

            // Check if user is the service provider
            if ($transaction->seller_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'onlyServiceProviderCanMarkCompleted'),
                ], 403);
            }

            // Check if transaction is a service transaction
            if ($transaction->transaction_type !== 'service') {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'actionOnlyForServiceTransactions'),
                ], 400);
            }

            // Check if transaction is in correct status
            if (!in_array($transaction->status, [\App\ServiceTransactionStatus::IN_PROGRESS->value])) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'serviceCanOnlyBeMarkedCompletedWhenInProgress'),
                ], 400);
            }

            // Update transaction status
            $transaction->status = \App\ServiceTransactionStatus::COMPLETED->value;
            $transaction->service_executed_at = now();
            $transaction->save();

            // Record in transaction history
            \App\Services\TransactionHistoryService::recordServiceCompleted($transaction, $user);

            // Send notification to client
            $client = $transaction->buyer;
            if ($client) {
                // You can add notification logic here
                // NotificationService::sendServiceCompletedNotification($client, $transaction);
            }

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'serviceMarkedAsCompletedSuccessfully'),
                'transaction' => $transaction->fresh()->load(['buyer', 'seller', 'product', 'product.category']),
            ]);

        } catch (\Exception $e) {
            \Log::error('Error marking service as completed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'errorMarkingServiceAsCompleted'),
            ], 500);
        }
    }

    /**
     * Confirm service delivery by client
     */
    public function confirmServiceDelivery(Request $request, $id)
    {
        try {
            $transaction = \App\Models\Transaction::findOrFail($id);
            $user = Auth::user();

            // Check if user is the client
            if ($transaction->buyer_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'onlyClientCanConfirmDelivery'),
                ], 403);
            }

            // Check if transaction is a service transaction
            if ($transaction->transaction_type !== 'service') {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'actionOnlyForServiceTransactions'),
                ], 400);
            }

            // Check if transaction is in correct status
            if ($transaction->status !== \App\ServiceTransactionStatus::COMPLETED->value) {
                return response()->json([
                    'success' => false,
                    'message' => $this->getMessage(Auth::user(), 'serviceDeliveryCanOnlyBeConfirmedWhenCompleted'),
                ], 400);
            }

            // Update transaction status to successful
            $transaction->status = \App\ServiceTransactionStatus::SUCCESSFUL->value;
            $transaction->service_confirmed_at = now();
            $transaction->save();

            // Record in transaction history
            \App\Services\TransactionHistoryService::recordServiceDeliveryConfirmed($transaction, $user);

            // Send notifications to both parties
            $serviceProvider = $transaction->seller;
            $client = $transaction->buyer;

            // Send review request notifications to both parties
            $this->createBuyerReviewRequestNotification($client, $transaction);
            $this->createSellerReviewRequestNotification($serviceProvider, $transaction);

            // Credit service provider's wallet and send notification
            $sellerPayout = CommissionService::calculateSellerPayout($transaction);
            $sellerAmount = $sellerPayout['sellerReceives'];

            // Calculate seller commission for display
            $sellerCommission = CommissionService::calculateSellerCommission($transaction->product->price);

            // Credit service provider's wallet
            $sellerBalanceBefore = $serviceProvider->balance ?? 0;
            $serviceProvider->balance = $sellerBalanceBefore + $sellerAmount;
            $serviceProvider->save();

            // Create wallet transaction record for service provider
            $sellerWalletTransaction = WalletTransaction::create([
                'user_id' => $serviceProvider->id,
                'type' => 'payment_received',
                'amount' => $sellerAmount, // Positive for service provider (addition)
                'balance_before' => $sellerBalanceBefore,
                'balance_after' => $serviceProvider->balance,
                'status' => 'completed',
                'description' => 'Payment received for service transaction #' . $transaction->reference_code . ' - ' . $transaction->product->title,
                'related_transaction_id' => $transaction->id,
                'metadata' => [
                    'seller_payout' => $sellerPayout,
                    'buyer_name' => $client->name(),
                    'service_provider_name' => $serviceProvider->name(),
                    'seller_commission_deducted' => $sellerCommission,
                    'transaction_type' => 'service',
                ],
                'processed_at' => now(),
            ]);

            // Generate service provider receipt
            $sellerReceipt = TransactionReceipt::create([
                'user_id' => $serviceProvider->id,
                'transaction_id' => $transaction->id,
                'wallet_transaction_id' => $sellerWalletTransaction->id,
                'amount' => $sellerAmount,
                'receipt_number' => TransactionReceipt::generateReceiptNumber(),
                'payment_method' => 'service_completion',
                'generated_at' => now(),
                'sent_at' => now(),
                'metadata' => [
                    'seller_payout' => $sellerPayout,
                    'buyer_name' => $client->name(),
                    'seller_name' => $serviceProvider->name(),
                    'product_title' => $transaction->product->title,
                    'product_price' => $sellerPayout['productPrice'],
                    'seller_commission_deducted' => $sellerCommission,
                    'transaction_type' => 'service_provider_payout',
                ],
            ]);

            // Send receipt email to service provider
            try {
                Mail::to($serviceProvider->email)->send(new \App\Mail\SellerReceiptMail($sellerReceipt));
            } catch (\Exception $e) {
                \Log::error('Failed to send service provider receipt email', [
                    'user_id' => $serviceProvider->id,
                    'receipt_number' => $sellerReceipt->receipt_number,
                    'error' => $e->getMessage(),
                ]);
            }

            // Send wallet credit notification to service provider with commission info
            $this->createWalletCreditNotification($serviceProvider, $transaction, $sellerAmount, $sellerCommission);

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'serviceDeliveryConfirmedSuccessfully'),
                'transaction' => $transaction->fresh()->load(['buyer', 'seller', 'product', 'product.category']),
            ]);

        } catch (\Exception $e) {
            \Log::error('Error confirming service delivery: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'errorConfirmingServiceDelivery'),
            ], 500);
        }
    }
}
