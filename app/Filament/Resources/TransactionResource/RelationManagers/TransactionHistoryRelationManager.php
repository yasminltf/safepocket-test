<?php

namespace App\Filament\Resources\TransactionResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionHistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'history';

    protected static ?string $recordTitleAttribute = 'action';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('action')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->columns([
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
                                'Transaction Reported' => 'warning',
                                'Transaction Refused' => 'danger',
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
                Tables\Filters\SelectFilter::make('action')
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

                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Action Initiator')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
} 