<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletWithdrawalResource\Pages;
use App\Models\WalletTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use App\Traits\NotificationService;
use App\Mail\WithdrawalApprovedMail;
use App\Mail\WithdrawalRejectedMail;
use Illuminate\Support\Facades\Mail;

class WalletWithdrawalResource extends Resource
{
    protected static ?string $model = WalletTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';

    protected static ?string $navigationGroup = 'Wallet Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Withdrawals';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('type', 'withdraw')
            ->where('status', 'pending')
            ->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', 'withdraw')
            ->with(['user', 'user.bankAccounts']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Withdrawal Details')
                    ->schema([
                        Forms\Components\TextInput::make('user.name')
                            ->label('User')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\TextInput::make('amount')
                            ->label('Amount')
                            ->prefix('€')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\TextInput::make('status')
                            ->label('Status')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\TextInput::make('description')
                            ->label('Description')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\KeyValue::make('metadata')
                            ->label('Bank Details')
                            ->disabled()
                            ->dehydrated(false)
                            ->keyLabel('Field')
                            ->valueLabel('Value'),
                        
                        Forms\Components\DateTimePicker::make('created_at')
                            ->label('Requested At')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),
                
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('EUR')
                    ->sortable()
                    ->weight(FontWeight::Bold),
                
                Tables\Columns\TextColumn::make('metadata.bank_name')
                    ->label('Bank')
                    ->getStateUsing(fn ($record) => $record->metadata['bank_name'] ?? 'N/A'),
                
                Tables\Columns\TextColumn::make('metadata.iban')
                    ->label('IBAN')
                    ->getStateUsing(fn ($record) => $record->metadata['iban'] ?? 'N/A')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'completed' => 'Approved',
                        'failed' => 'Rejected',
                        default => $state,
                    }),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Requested At')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Processed At')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Approved',
                        'failed' => 'Rejected',
                    ])
                    ->default('pending'),
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('approve')
                        ->label('Approve Withdrawal')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Withdrawal')
                        ->modalDescription('Are you sure you want to approve this withdrawal? This action cannot be undone.')
                        ->modalSubmitActionLabel('Yes, approve')
                        ->action(function ($record) {
                            try {
                                DB::transaction(function () use ($record) {
                                    // Update withdrawal status
                                    $record->update([
                                        'status' => 'completed',
                                        'processed_at' => now(),
                                    ]);

                                    // Send email notification
                                    try {
                                        Mail::to($record->user->email)->send(new WithdrawalApprovedMail($record));
                                    } catch (\Exception $e) {
                                        \Log::error('Failed to send withdrawal approval email', [
                                            'user_id' => $record->user->id,
                                            'withdrawal_id' => $record->id,
                                            'error' => $e->getMessage()
                                        ]);
                                    }

                                    // Send in-app notification
                                    $notificationService = new class {
                                        use NotificationService;
                                    };
                                    
                                    $notificationService->createCustomNotification(
                                        $record->user,
                                        [
                                            'type' => \App\Models\Notification::TYPE_WITHDRAWAL_APPROVED,
                                            'title' => 'Withdrawal Approved',
                                            'message' => 'Your withdrawal request for €' . number_format($record->amount, 2) . ' has been approved and will be processed within 1-3 business days.',
                                            'icon' => 'tick-circle',
                                            'metadata' => [
                                                'withdrawal_id' => $record->id,
                                                'amount' => $record->amount,
                                                'bank_name' => $record->metadata['bank_name'] ?? 'N/A',
                                                'iban' => $record->metadata['iban'] ?? 'N/A',
                                            ]
                                        ]
                                    );
                                });

                                Notification::make()
                                    ->title('Withdrawal Approved')
                                    ->body('The withdrawal has been approved and the user has been notified.')
                                    ->success()
                                    ->send();

                            } catch (\Exception $e) {
                                \Log::error('Failed to approve withdrawal', [
                                    'withdrawal_id' => $record->id,
                                    'error' => $e->getMessage()
                                ]);

                                Notification::make()
                                    ->title('Error')
                                    ->body('Failed to approve withdrawal. Please try again.')
                                    ->danger()
                                    ->send();
                            }
                        }),
                    
                    Action::make('reject')
                        ->label('Reject Withdrawal')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->modalHeading('Reject Withdrawal')
                        ->modalDescription('Are you sure you want to reject this withdrawal? The amount will be refunded to the user\'s wallet.')
                        ->modalSubmitActionLabel('Yes, reject')
                        ->form([
                            Forms\Components\Textarea::make('rejection_reason')
                                ->label('Rejection Reason')
                                ->required()
                                ->maxLength(500)
                                ->helperText('Please provide a reason for rejecting this withdrawal request.'),
                        ])
                        ->action(function ($record, array $data) {
                            try {
                                DB::transaction(function () use ($record, $data) {
                                    // Refund the amount to user's wallet
                                    $user = $record->user;
                                    $user->balance = $user->balance + $record->amount;
                                    $user->save();

                                    // Create refund transaction record
                                    WalletTransaction::create([
                                        'user_id' => $user->id,
                                        'type' => 'withdrawal_refund',
                                        'amount' => $record->amount, // Positive amount for refund
                                        'balance_before' => $user->balance - $record->amount,
                                        'balance_after' => $user->balance,
                                        'status' => 'completed',
                                        'description' => 'Withdrawal refund - ' . ($data['rejection_reason'] ?? 'Rejected by admin'),
                                        'metadata' => [
                                            'original_withdrawal_id' => $record->id,
                                            'rejection_reason' => $data['rejection_reason'] ?? 'Rejected by admin',
                                        ],
                                        'processed_at' => now(),
                                    ]);

                                    // Update withdrawal status
                                    $record->update([
                                        'status' => 'failed',
                                        'processed_at' => now(),
                                        'metadata' => array_merge($record->metadata ?? [], [
                                            'rejection_reason' => $data['rejection_reason'] ?? 'Rejected by admin',
                                            'rejected_at' => now()->toISOString(),
                                        ]),
                                    ]);

                                    // Send email notification
                                    try {
                                        Mail::to($user->email)->send(new WithdrawalRejectedMail($record, $data['rejection_reason']));
                                    } catch (\Exception $e) {
                                        \Log::error('Failed to send withdrawal rejection email', [
                                            'user_id' => $user->id,
                                            'withdrawal_id' => $record->id,
                                            'error' => $e->getMessage()
                                        ]);
                                    }

                                    // Send in-app notification
                                    $notificationService = new class {
                                        use NotificationService;
                                    };
                                    
                                    $notificationService->createCustomNotification(
                                        $user,
                                        [
                                            'type' => \App\Models\Notification::TYPE_WITHDRAWAL_REJECTED,
                                            'title' => 'Withdrawal Rejected',
                                            'message' => 'Your withdrawal request for €' . number_format($record->amount, 2) . ' has been rejected. The amount has been refunded to your wallet.',
                                            'icon' => 'close-circle',
                                            'metadata' => [
                                                'withdrawal_id' => $record->id,
                                                'amount' => $record->amount,
                                                'rejection_reason' => $data['rejection_reason'] ?? 'Rejected by admin',
                                            ]
                                        ]
                                    );
                                });

                                Notification::make()
                                    ->title('Withdrawal Rejected')
                                    ->body('The withdrawal has been rejected, amount refunded, and the user has been notified.')
                                    ->success()
                                    ->send();

                            } catch (\Exception $e) {
                                \Log::error('Failed to reject withdrawal', [
                                    'withdrawal_id' => $record->id,
                                    'error' => $e->getMessage()
                                ]);

                                Notification::make()
                                    ->title('Error')
                                    ->body('Failed to reject withdrawal. Please try again.')
                                    ->danger()
                                    ->send();
                            }
                        }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Bulk actions can be added here if needed
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Withdrawal Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('user.name')
                                    ->label('User'),
                                Infolists\Components\TextEntry::make('user.email')
                                    ->label('Email'),
                                Infolists\Components\TextEntry::make('amount')
                                    ->label('Amount')
                                    ->money('EUR'),
                                Infolists\Components\TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'failed' => 'danger',
                                        default => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('description')
                                    ->label('Description'),
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Requested At')
                                    ->dateTime(),
                            ]),
                    ]),

                Infolists\Components\Section::make('Bank Details')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('metadata.bank_name')
                                    ->label('Bank Name'),
                                Infolists\Components\TextEntry::make('metadata.iban')
                                    ->label('IBAN'),
                                Infolists\Components\TextEntry::make('metadata.full_name')
                                    ->label('Account Holder'),
                                Infolists\Components\TextEntry::make('metadata.net_amount')
                                    ->label('Net Amount')
                                    ->money('EUR'),
                                Infolists\Components\TextEntry::make('metadata.fee')
                                    ->label('Fee')
                                    ->money('EUR'),
                                Infolists\Components\TextEntry::make('metadata.gross_amount')
                                    ->label('Gross Amount')
                                    ->money('EUR'),
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Processing Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('processed_at')
                                    ->label('Processed At')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('metadata.rejection_reason')
                                    ->label('Rejection Reason')
                                    ->visible(fn ($record) => $record->status === 'failed'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWalletWithdrawals::route('/'),
            'view' => Pages\ViewWalletWithdrawal::route('/{record}'),
        ];
    }
} 