<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Transaction;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'buyerTransactions';

    protected static ?string $title = 'Transactions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'payment' => 'Payment',
                        'confirmation' => 'Confirmation',
                        'shipping' => 'Shipping',
                        'delivery' => 'Delivery',
                        'successful' => 'Successful',
                        'canceled' => 'Canceled',
                        'expired' => 'Expired',
                        'refunded' => 'Refunded',
                    ])
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Transaction ID')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'buy' => 'success',
                        'sell' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('product.title')
                    ->label('Product')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\TextColumn::make('product.price')
                    ->label('Price')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('buyer.name')
                    ->label('Buyer')
                    ->getStateUsing(fn($record) => $record->buyer?->name())
                    ->searchable(),

                Tables\Columns\TextColumn::make('seller.name')
                    ->label('Seller')
                    ->getStateUsing(fn($record) => $record->seller?->name())
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'payment' => 'warning',
                        'confirmation' => 'info',
                        'shipping' => 'info',
                        'delivery' => 'info',
                        'successful' => 'success',
                        'canceled' => 'danger',
                        'expired' => 'danger',
                        'refunded' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'payment' => 'Payment',
                        'confirmation' => 'Confirmation',
                        'shipping' => 'Shipping',
                        'delivery' => 'Delivery',
                        'successful' => 'Successful',
                        'canceled' => 'Canceled',
                        'expired' => 'Expired',
                        'refunded' => 'Refunded',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'buy' => 'Buy',
                        'sell' => 'Sell',
                    ]),
            ])
            ->headerActions([
                // Transactions are typically created through the frontend
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => 
                $query->where('buyer_id', $this->ownerRecord->id)
                      ->orWhere('seller_id', $this->ownerRecord->id)
            );
    }
} 