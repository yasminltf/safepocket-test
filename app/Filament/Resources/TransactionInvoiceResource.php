<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionInvoiceResource\Pages;
use App\Models\TransactionInvoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\WalletTransaction;
use App\Services\CommissionService;
use App\Traits\NotificationService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\TransactionReceiptMail;
use App\Models\TransactionReceipt;
use App\Services\TransactionHistoryService;

class TransactionInvoiceResource extends Resource
{
    use NotificationService;

    protected static ?string $model = TransactionInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Financial';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Invoice Details')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(),

                        Forms\Components\Select::make('transaction_id')
                            ->relationship('transaction', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(),

                        Forms\Components\TextInput::make('invoice_number')
                            ->required()
                            ->disabled(),

                        Forms\Components\TextInput::make('amount')
                            ->numeric()
                            ->prefix('€')
                            ->required()
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'cancelled' => 'Cancelled',
                                'expired' => 'Expired',
                            ])
                            ->required()
                            ->disabled(),

                        Forms\Components\TextInput::make('payment_method')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Timestamps')
                    ->schema([
                        Forms\Components\DateTimePicker::make('sent_at')
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('paid_at')
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('expires_at')
                            ->disabled(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('Invoice Number')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->copyable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->getStateUsing(fn($record) => $record->user?->name())
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction.id')
                    ->label('Transaction')
                    ->url(fn ($record) => route('filament.admin.resources.transactions.edit', $record->transaction_id))
                    ->openUrlInNewTab()
                    ->copyable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('EUR')
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'cancelled' => 'danger',
                        'expired' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Expires')
                    ->dateTime()
                    ->sortable()
                    ->color(fn ($record) => $record->expires_at && $record->expires_at->isPast() ? 'danger' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                        'expired' => 'Expired',
                    ]),
                Filter::make('pending_only')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'pending'))
                    ->label('Pending Only'),
                Filter::make('expired')
                    ->query(fn (Builder $query): Builder => $query->where('expires_at', '<', now()))
                    ->label('Expired'),
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('confirm_payment')
                        ->label('Confirm Payment')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Confirm Payment')
                        ->modalDescription('Are you sure you want to mark this invoice as paid? This will update the transaction status to "waiting for shipping".')
                        ->modalSubmitActionLabel('Confirm Payment')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->action(function ($record) {
                            // Create an instance with the trait
                            $notificationService = new class {
                                use NotificationService;
                            };

                            try {
                                // Mark invoice as paid
                                $record->markAsPaid();

                                // Process the transaction
                                $transaction = $record->transaction;
                                if ($transaction) {
                                    // if transaction is not open, add amount to payer wallet
                                    if (!$transaction->isOpen()) {
                                        $buyerBalanceBefore = $transaction->buyer->balance ?? 0;
                                        $buyerBalanceAfter = $buyerBalanceBefore + $record->amount;
                                        WalletTransaction::create([
                                            'user_id' => $transaction->buyer_id,
                                            'type' => 'transaction_refund',
                                            'amount' => $record->amount,
                                            'balance_before' => $buyerBalanceBefore,
                                            'balance_after' => $buyerBalanceBefore + $record->amount,
                                            'status' => 'completed',
                                            'description' => 'Payment returned for transaction #' . $transaction->id,
                                            'related_transaction_id' => $transaction->id,
                                            'processed_at' => now(),
                                            'metadata' => [
                                                'invoice_id' => $record->id,
                                                'payment_method' => 'invoice',
                                                'refund_amount' => $record->amount,
                                            ]
                                        ]);
                                        $transaction->buyer->increment('balance', $record->amount);
                                        $transaction->buyer->save();
                                        $notificationService->createTransactionInvoiceRefundNotification($transaction->buyer, $transaction, $record->amount);

                                        Notification::make()
                                            ->title('Payment Returned')
                                            ->body('Payment has been returned to the buyer\'s wallet.')
                                            ->success()
                                            ->send();
                                    } else {
                                        // Update transaction status based on transaction type
                                        if ($transaction->isServiceTransaction()) {
                                            // For service transactions, set to ACCEPTED (payment completed, waiting for service start)
                                            $transaction->update([
                                                'status' => \App\ServiceTransactionStatus::ACCEPTED->value,
                                                'payment_completed_at' => now(),
                                            ]);
                                        } else {
                                            // For product transactions, set to COMPLETED (waiting for shipping)
                                            $transaction->update([
                                                'status' => \App\TransactionStatus::COMPLETED->value,
                                                'payment_completed_at' => now(),
                                            ]);
                                        }

                                        $buyerBalanceBefore = $transaction->buyer->balance ?? 0;
                                        $walletTransaction = WalletTransaction::create([
                                            'user_id' => $transaction->buyer_id,
                                            'type' => 'transaction_payment',
                                            'amount' => $record->amount,
                                            'balance_before' => $buyerBalanceBefore,
                                            'balance_after' => $buyerBalanceBefore + $record->amount,
                                            'status' => 'completed',
                                            'description' => 'Payment for transaction #' . $transaction->id,
                                            'related_transaction_id' => $transaction->id,
                                            'processed_at' => now(),
                                            'metadata' => [
                                                'invoice_id' => $record->id,
                                                'payment_method' => 'invoice',
                                                'payment_amount' => $record->amount,
                                            ]
                                        ]);

                                        // Generate transaction receipt for invoice payment
                                        $receipt = TransactionReceipt::create([
                                            'user_id' => $transaction->buyer_id,
                                            'transaction_id' => $transaction->id,
                                            'wallet_transaction_id' => $walletTransaction->id,
                                            'amount' => $record->amount,
                                            'receipt_number' => TransactionReceipt::generateReceiptNumber(),
                                            'payment_method' => 'invoice',
                                            'generated_at' => now(),
                                            'sent_at' => now(),
                                            'metadata' => [
                                                'invoice_id' => $record->id,
                                                'buyer_name' => $transaction->buyer->name(),
                                                'seller_name' => $transaction->seller->name(),
                                                'product_title' => $transaction->product->title ?? 'Service',
                                                'payment_method' => 'invoice',
                                            ]
                                        ]);

                                        // Send receipt email to buyer
                                        try {
                                            Mail::to($transaction->buyer->email)->send(new TransactionReceiptMail($receipt));
                                        } catch (\Exception $e) {
                                            Log::error('Failed to send transaction receipt email for invoice payment', [
                                                'user_id' => $transaction->buyer_id,
                                                'receipt_number' => $receipt->receipt_number,
                                                'invoice_id' => $record->id,
                                                'error' => $e->getMessage()
                                            ]);
                                        }

                                        // Calculate payment breakdown for seller notification
                                        $paymentBreakdown = CommissionService::calculatePaymentBreakdown($transaction, $transaction->buyer);

                                        // Send payment notification email to seller
                                        try {
                                            Mail::to($transaction->seller->email)->send(new \App\Mail\SellerPaymentNotificationMail(
                                                $transaction,
                                                $transaction->buyer,
                                                $transaction->seller,
                                                $paymentBreakdown
                                            ));
                                        } catch (\Exception $e) {
                                            Log::error('Failed to send seller payment notification email for invoice payment', [
                                                'seller_id' => $transaction->seller->id,
                                                'transaction_id' => $transaction->id,
                                                'invoice_id' => $record->id,
                                                'error' => $e->getMessage()
                                            ]);
                                        }

                                        // Create invoice approved notification to Buyer
                                        $notificationService->createTransactionInvoiceApprovedNotificationForBuyer($transaction, $record->amount);
                                        $notificationService->createTransactionInvoiceApprovedNotificationForSeller($transaction, $record->amount);

                                        // Record payment completion in history
                                        TransactionHistoryService::recordPaymentCompleted($transaction, $transaction->buyer, null);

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
                                                'user_id' => $transaction->buyer->id,
                                                'transaction_id' => $transaction->id,
                                                'discount_amount' => $discountAmount,
                                                'original_amount' => $originalCommission,
                                                'final_amount' => $finalCommission,
                                                'used_at' => now(),
                                                'metadata' => [
                                                    'payment_breakdown' => $paymentBreakdown,
                                                    'discount_code_details' => $discountCode,
                                                    'transaction_reference' => $transaction->reference_code
                                                ]
                                            ]);

                                            // Increment usage count for count-based discount codes
                                            if ($discountCode['type'] === 'count_based') {
                                                $discountCodeModel = \App\Models\DiscountCode::find($discountCode['id']);
                                                if ($discountCodeModel) {
                                                    $discountCodeModel->increment('current_usage_count');
                                                }
                                            }
                                        }

                                        Notification::make()
                                            ->title('Payment Confirmed')
                                            ->body('Invoice has been marked as paid and transaction status updated to "waiting for shipping".')
                                            ->success()
                                            ->send();
                                    }
                                }
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Failed to confirm payment: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('deny_payment')
                        ->label('Deny Payment')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Deny Payment')
                        ->modalDescription('Are you sure you want to deny this payment? This will mark the invoice as cancelled.')
                        ->modalSubmitActionLabel('Deny Payment')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->action(function ($record) {
                            $record->update(['status' => 'cancelled']);
                            Notification::make()
                                ->title('Payment Denied')
                                ->body('Invoice has been marked as cancelled.')
                                ->warning()
                                ->send();
                        }),

                    Action::make('mark_expired')
                        ->label('Mark as Expired')
                        ->icon('heroicon-o-clock')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalHeading('Mark as Expired')
                        ->modalDescription('Are you sure you want to mark this invoice as expired?')
                        ->modalSubmitActionLabel('Mark Expired')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->action(function ($record) {
                            $record->markAsExpired();
                            Notification::make()
                                ->title('Invoice Expired')
                                ->body('Invoice has been marked as expired.')
                                ->warning()
                                ->send();
                        }),

                    Action::make('resend_email')
                        ->label('Resend Email')
                        ->icon('heroicon-o-envelope')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->action(function ($record) {
                            try {
                                Mail::to($record->user->email)->send(new \App\Mail\TransactionInvoiceMail($record));
                                Notification::make()
                                    ->title('Email Sent')
                                    ->body('Invoice email has been resent to the customer.')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Failed to send email: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Invoice Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('invoice_number')
                            ->label('Invoice Number')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('amount')
                            ->label('Amount')
                            ->money('EUR')
                            ->color('success'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'paid' => 'success',
                                'cancelled' => 'danger',
                                'expired' => 'gray',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('payment_method')
                            ->label('Payment Method'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Customer Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Customer Name')
                            ->getStateUsing(fn($record) => $record->user?->name()),
                        Infolists\Components\TextEntry::make('user.email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('user.phoneVerification.phone_number')
                            ->label('Phone Number'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Transaction Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('transaction.id')
                            ->label('Transaction ID'),
                        Infolists\Components\TextEntry::make('transaction.product.title')
                            ->label('Product'),
                        Infolists\Components\TextEntry::make('transaction.seller.name')
                            ->label('Seller')
                            ->getStateUsing(fn($record) => $record->transaction?->seller?->name()),
                        Infolists\Components\TextEntry::make('transaction.buyer.name')
                            ->label('Buyer')
                            ->getStateUsing(fn($record) => $record->transaction?->buyer?->name()),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Timestamps')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('sent_at')
                            ->label('Sent At')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('paid_at')
                            ->label('Paid At')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('expires_at')
                            ->label('Expires At')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactionInvoices::route('/'),
            'create' => Pages\CreateTransactionInvoice::route('/create'),
            'edit' => Pages\EditTransactionInvoice::route('/{record}/edit'),
            'view' => Pages\ViewTransactionInvoice::route('/{record}'),
        ];
    }
}
