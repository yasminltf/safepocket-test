<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionHistoryResource\Pages;
use App\Models\TransactionHistory;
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

class TransactionHistoryResource extends Resource
{
    protected static ?string $model = TransactionHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Transaction Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Transaction History';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('History Details')
                    ->schema([
                        Forms\Components\Select::make('transaction_id')
                            ->relationship('transaction', 'reference_code')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('user_id')
                            ->label('Action Initiator')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Forms\Components\TextInput::make('action')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),

                        Forms\Components\KeyValue::make('metadata')
                            ->label('Additional Data')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('System Information')
                    ->schema([
                        Forms\Components\TextInput::make('ip_address')
                            ->label('IP Address')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('user_agent')
                            ->label('User Agent')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('previous_status')
                            ->label('Previous Status')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('new_status')
                            ->label('New Status')
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction.reference_code')
                    ->label('Transaction ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('action_name')
                    ->label('Action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Transaction Created' => 'success',
                        'Payment Completed' => 'success',
                        'Delivery Confirmed' => 'success',
                        'Dispute Opened' => 'warning',
                        'Dispute Resolved' => 'success',
                        'Transaction Cancelled' => 'danger',
                        'Transaction Expired' => 'danger',
                        'Transaction Refunded' => 'info',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Action Initiator')
                    ->searchable()
                    ->sortable()
                    ->default('System'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('status_change_description')
                    ->label('Status Change')
                    ->limit(50)
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->options([
                        'created' => 'Transaction Created',
                        'buyer_confirmed' => 'Buyer Confirmed',
                        'seller_confirmed' => 'Seller Confirmed',
                        'payment_completed' => 'Payment Completed',
                        'shipping_started' => 'Shipping Started',
                        'shipping_completed' => 'Shipping Completed',
                        'delivery_confirmed' => 'Delivery Confirmed',
                        'dispute_opened' => 'Dispute Opened',
                        'dispute_resolved' => 'Dispute Resolved',
                        'cancelled' => 'Transaction Cancelled',
                        'expired' => 'Transaction Expired',
                        'refunded' => 'Transaction Refunded',
                        'status_changed' => 'Status Changed',
                        'edited' => 'Transaction Edited',
                        'closed' => 'Transaction Closed',
                        'reported' => 'Transaction Reported',
                        'refused' => 'Transaction Refused',
                    ])
                    ->multiple()
                    ->searchable(),

                SelectFilter::make('user_id')
                    ->label('Action Initiator')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Transaction Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('transaction.reference_code')
                            ->label('Transaction ID')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('transaction.product.title')
                            ->label('Product'),

                        Infolists\Components\TextEntry::make('transaction.buyer.name')
                            ->label('Buyer'),

                        Infolists\Components\TextEntry::make('transaction.seller.name')
                            ->label('Seller'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Action Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('action_name')
                            ->label('Action')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Transaction Created' => 'success',
                                'Payment Completed' => 'success',
                                'Delivery Confirmed' => 'success',
                                'Dispute Opened' => 'warning',
                                'Dispute Resolved' => 'success',
                                'Transaction Cancelled' => 'danger',
                                'Transaction Expired' => 'danger',
                                'Transaction Refunded' => 'info',
                                'Transaction Reported' => 'warning',
                                'Transaction Refused' => 'danger',
                                default => 'gray',
                            }),

                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Action Initiator')
                            ->default('System'),

                        Infolists\Components\TextEntry::make('description')
                            ->label('Description')
                            ->markdown(),

                        Infolists\Components\TextEntry::make('status_change_description')
                            ->label('Status Change')
                            ->visible(fn ($record) => $record->status_change_description !== null),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('System Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP Address')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->copyable()
                            ->limit(100),

                        Infolists\Components\TextEntry::make('previous_status')
                            ->label('Previous Status')
                            ->formatStateUsing(fn ($state) => $state ? "Status {$state}" : 'N/A'),

                        Infolists\Components\TextEntry::make('new_status')
                            ->label('New Status')
                            ->formatStateUsing(fn ($state) => $state ? "Status {$state}" : 'N/A'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Additional Data')
                    ->schema([
                        Infolists\Components\KeyValueEntry::make('metadata')
                            ->label('Metadata')
                            ->visible(fn ($record) => !empty($record->metadata)),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Timestamps')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('M j, Y g:i A'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime('M j, Y g:i A'),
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
            'index' => Pages\ListTransactionHistories::route('/'),
            'create' => Pages\CreateTransactionHistory::route('/create'),
            'view' => Pages\ViewTransactionHistory::route('/{record}'),
            'edit' => Pages\EditTransactionHistory::route('/{record}/edit'),
        ];
    }
}
