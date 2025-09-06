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

class TransactionInvoiceResource extends Resource
{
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
                            try {
                                // Mark invoice as paid
                                $record->markAsPaid();

                                // Process the transaction
                                $transaction = $record->transaction;
                                if ($transaction) {
                                    // Update transaction status based on transaction type
                                    if ($transaction->isServiceTransaction()) {
                                        // For service transactions, set to ACCEPTED (payment completed, waiting for service start)
                                        $transaction->update(['status' => \App\ServiceTransactionStatus::ACCEPTED->value]);
                                    } else {
                                        // For product transactions, set to COMPLETED (waiting for shipping)
                                        $transaction->update(['status' => \App\TransactionStatus::COMPLETED->value]);
                                    }

                                    // Create wallet transaction for the seller
                                    $paymentBreakdown = $record->metadata['payment_breakdown'] ?? null;
                                    if ($paymentBreakdown) {
                                        $sellerAmount = $paymentBreakdown['seller_amount'] ?? $transaction->product->price;

                                        WalletTransaction::create([
                                            'user_id' => $transaction->seller_id,
                                            'type' => 'transaction_payment',
                                            'amount' => $sellerAmount,
                                            'balance_before' => $transaction->seller->balance,
                                            'balance_after' => $transaction->seller->balance + $sellerAmount,
                                            'status' => 'completed',
                                            'description' => 'Payment received for transaction #' . $transaction->id,
                                            'related_transaction_id' => $transaction->id,
                                            'processed_at' => now(),
                                            'metadata' => [
                                                'invoice_id' => $record->id,
                                                'payment_method' => 'invoice',
                                            ]
                                        ]);

                                        // Update seller balance
                                        $transaction->seller->increment('balance', $sellerAmount);
                                    }
                                }

                                Notification::make()
                                    ->title('Payment Confirmed')
                                    ->body('Invoice has been marked as paid and transaction status updated to "waiting for shipping".')
                                    ->success()
                                    ->send();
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
                                \Mail::to($record->user->email)->send(new \App\Mail\TransactionInvoiceMail($record));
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
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('confirm_payments')
                        ->label('Confirm Selected Payments')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Confirm Multiple Payments')
                        ->modalDescription('Are you sure you want to mark all selected invoices as paid?')
                        ->modalSubmitActionLabel('Confirm Payments')
                        ->action(function ($records) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    try {
                                        $record->markAsPaid();

                                        // Process the transaction
                                        $transaction = $record->transaction;
                                        if ($transaction) {
                                            // Update transaction status based on transaction type
                                            if ($transaction->isServiceTransaction()) {
                                                // For service transactions, set to ACCEPTED (payment completed, waiting for service start)
                                                $transaction->update(['status' => \App\ServiceTransactionStatus::ACCEPTED->value]);
                                            } else {
                                                // For product transactions, set to COMPLETED (waiting for shipping)
                                                $transaction->update(['status' => \App\TransactionStatus::COMPLETED->value]);
                                            }

                                            // Create wallet transaction for the seller
                                            $paymentBreakdown = $record->metadata['payment_breakdown'] ?? null;
                                            if ($paymentBreakdown) {
                                                $sellerAmount = $paymentBreakdown['seller_amount'] ?? $transaction->product->price;

                                                WalletTransaction::create([
                                                    'user_id' => $transaction->seller_id,
                                                    'type' => 'transaction_payment',
                                                    'amount' => $sellerAmount,
                                                    'balance_before' => $transaction->seller->balance,
                                                    'balance_after' => $transaction->seller->balance + $sellerAmount,
                                                    'status' => 'completed',
                                                    'description' => 'Payment received for transaction #' . $transaction->id,
                                                    'related_transaction_id' => $transaction->id,
                                                    'processed_at' => now(),
                                                    'metadata' => [
                                                        'invoice_id' => $record->id,
                                                        'payment_method' => 'invoice',
                                                    ]
                                                ]);

                                                // Update seller balance
                                                $transaction->seller->increment('balance', $sellerAmount);
                                            }
                                        }

                                        $count++;
                                    } catch (\Exception $e) {
                                        // Log error but continue with others
                                    }
                                }
                            }
                            Notification::make()
                                ->title('Payments Confirmed')
                                ->body("Successfully confirmed {$count} payments.")
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('deny_payments')
                        ->label('Deny Selected Payments')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Deny Multiple Payments')
                        ->modalDescription('Are you sure you want to deny all selected invoices?')
                        ->modalSubmitActionLabel('Deny Payments')
                        ->action(function ($records) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    try {
                                        $record->update(['status' => 'cancelled']);
                                        $count++;
                                    } catch (\Exception $e) {
                                        // Log error but continue with others
                                    }
                                }
                            }
                            Notification::make()
                                ->title('Payments Denied')
                                ->body("Successfully denied {$count} payments.")
                                ->warning()
                                ->send();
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
