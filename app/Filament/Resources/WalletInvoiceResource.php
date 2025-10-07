<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletInvoiceResource\Pages;
use App\Models\WalletInvoice;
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
use App\Traits\NotificationService;
use Illuminate\Support\Facades\Mail;

class WalletInvoiceResource extends Resource
{
    protected static ?string $model = WalletInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'Financial';

    protected static ?int $navigationSort = 2;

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

                Forms\Components\Section::make('Metadata')
                    ->schema([
                        Forms\Components\Textarea::make('metadata')
                            ->disabled()
                            ->columnSpanFull()
                            ->formatStateUsing(function ($state) {
                                if (is_array($state)) {
                                    return json_encode($state, JSON_PRETTY_PRINT);
                                }
                                return $state;
                            }),
                    ])
                    ->collapsible(),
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
                        ->modalDescription('Are you sure you want to mark this invoice as paid? This will credit the user\'s wallet.')
                        ->modalSubmitActionLabel('Confirm Payment')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->action(function ($record) {
                            try {
                                // Mark invoice as paid
                                $record->markAsPaid();

                                // Create wallet transaction
                                WalletTransaction::create([
                                    'user_id' => $record->user_id,
                                    'type' => 'deposit',
                                    'amount' => $record->amount,
                                    'balance_before' => $record->user->balance,
                                    'balance_after' => $record->user->balance + $record->amount,
                                    'status' => 'completed',
                                    'description' => 'Wallet deposit via invoice #' . $record->invoice_number,
                                    'processed_at' => now(),
                                    'metadata' => [
                                        'invoice_id' => $record->id,
                                        'payment_method' => 'invoice',
                                    ]
                                ]);

                                // Update user balance
                                $record->user->increment('balance', $record->amount);

                                // Send notification to user
                                $notificationService = new class {
                                    use NotificationService;
                                };

                                $notificationService->createCustomNotification(
                                    $record->user,
                                    [
                                        'type' => \App\Models\Notification::TYPE_WALLET_CREDIT,
                                        'title' => 'Payment Confirmed',
                                        'message' => 'Your invoice payment of €' . number_format($record->amount, 2) . ' has been confirmed and credited to your wallet.',
                                        'icon' => 'tick-circle',
                                        'target_link' => route('wallet.index'),
                                        'metadata' => [
                                            'invoice_id' => $record->id,
                                            'invoice_number' => $record->invoice_number,
                                            'amount' => $record->amount,
                                            'payment_method' => 'invoice',
                                        ]
                                    ]
                                );

                                Notification::make()
                                    ->title('Payment Confirmed')
                                    ->body('Invoice has been marked as paid and wallet credited.')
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
                            
                            // Send notification to user
                            $notificationService = new class {
                                use NotificationService;
                            };

                            $notificationService->createCustomNotification(
                                $record->user,
                                [
                                    'type' => 'invoice_payment_denied',
                                    'title' => 'Payment Denied',
                                    'message' => 'Your invoice payment of €' . number_format($record->amount, 2) . ' has been denied. Please contact support if you have any questions.',
                                    'icon' => 'close-circle',
                                    'target_link' => route('wallet.index'),
                                    'metadata' => [
                                        'invoice_id' => $record->id,
                                        'invoice_number' => $record->invoice_number,
                                        'amount' => $record->amount,
                                        'status' => 'cancelled',
                                    ]
                                ]
                            );
                            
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
                                Mail::to($record->user->email)->send(new \App\Mail\WalletInvoiceMail($record));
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
                            $notificationService = new class {
                                use NotificationService;
                            };
                            
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    try {
                                        $record->markAsPaid();

                                        // Create wallet transaction
                                        WalletTransaction::create([
                                            'user_id' => $record->user_id,
                                            'type' => 'deposit',
                                            'amount' => $record->amount,
                                            'balance_before' => $record->user->balance,
                                            'balance_after' => $record->user->balance + $record->amount,
                                            'status' => 'completed',
                                            'description' => 'Wallet deposit via invoice #' . $record->invoice_number,
                                            'processed_at' => now(),
                                            'metadata' => [
                                                'invoice_id' => $record->id,
                                                'payment_method' => 'invoice',
                                            ]
                                        ]);

                                        // Update user balance
                                        $record->user->increment('balance', $record->amount);

                                        // Send notification to user
                                        $notificationService->createCustomNotification(
                                            $record->user,
                                            [
                                                'type' => \App\Models\Notification::TYPE_WALLET_CREDIT,
                                                'title' => 'Payment Confirmed',
                                                'message' => 'Your invoice payment of €' . number_format($record->amount, 2) . ' has been confirmed and credited to your wallet.',
                                                'icon' => 'tick-circle',
                                                'target_link' => route('wallet.index'),
                                                'metadata' => [
                                                    'invoice_id' => $record->id,
                                                    'invoice_number' => $record->invoice_number,
                                                    'amount' => $record->amount,
                                                    'payment_method' => 'invoice',
                                                ]
                                            ]
                                        );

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
                            $notificationService = new class {
                                use NotificationService;
                            };
                            
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    try {
                                        $record->update(['status' => 'cancelled']);
                                        
                                        // Send notification to user
                                        $notificationService->createCustomNotification(
                                            $record->user,
                                            [
                                                'type' => 'invoice_payment_denied',
                                                'title' => 'Payment Denied',
                                                'message' => 'Your invoice payment of €' . number_format($record->amount, 2) . ' has been denied. Please contact support if you have any questions.',
                                                'icon' => 'close-circle',
                                                'target_link' => route('wallet.index'),
                                                'metadata' => [
                                                    'invoice_id' => $record->id,
                                                    'invoice_number' => $record->invoice_number,
                                                    'amount' => $record->amount,
                                                    'status' => 'cancelled',
                                                ]
                                            ]
                                        );
                                        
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
                        Infolists\Components\TextEntry::make('user.balance')
                            ->label('Current Balance')
                            ->money('EUR'),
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

                Infolists\Components\Section::make('Metadata')
                    ->schema([
                        Infolists\Components\TextEntry::make('metadata')
                            ->label('Additional Details')
                            ->columnSpanFull()
                            ->formatStateUsing(function ($state) {
                                if (is_array($state)) {
                                    return json_encode($state, JSON_PRETTY_PRINT);
                                }
                                return $state;
                            }),
                    ])
                    ->collapsible(),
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
            'index' => Pages\ListWalletInvoices::route('/'),
            'create' => Pages\CreateWalletInvoice::route('/create'),
            'edit' => Pages\EditWalletInvoice::route('/{record}/edit'),
            'view' => Pages\ViewWalletInvoice::route('/{record}'),
        ];
    }
}
