<?php

namespace App\Filament\Resources\TransactionResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ShippingRelationManager extends RelationManager
{
    protected static string $relationship = 'shipping';

    protected static ?string $recordTitleAttribute = 'tracking_code';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('tracking_code')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('website')
                    ->url()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\DateTimePicker::make('shipped_at'),
                Forms\Components\DateTimePicker::make('delivered_at'),
                Forms\Components\FileUpload::make('receipt_path')
                    ->label('Shipping Receipt')
                    ->directory('shipping-receipts')
                    ->acceptedFileTypes(['image/*', 'application/pdf'])
                    ->maxSize(5120),
                Forms\Components\FileUpload::make('delivery_image_path')
                    ->label('Delivery Image')
                    ->directory('delivery-images')
                    ->acceptedFileTypes(['image/*'])
                    ->maxSize(5120),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('tracking_code')
            ->columns([
                Tables\Columns\TextColumn::make('tracking_code')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('website')
                    ->url()
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('shipped_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('delivered_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('receipt_path')
                    ->label('Receipt')
                    ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No'),
                Tables\Columns\TextColumn::make('delivery_image_path')
                    ->label('Image')
                    ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No'),
            ])
            ->filters([
                //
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
            ]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\TextEntry::make('tracking_code')
                    ->copyable(),
                Infolists\Components\TextEntry::make('website')
                    ->url()
                    ->openUrlInNewTab(),
                Infolists\Components\TextEntry::make('description')
                    ->columnSpanFull(),
                Infolists\Components\TextEntry::make('shipped_at')
                    ->dateTime(),
                Infolists\Components\TextEntry::make('delivered_at')
                    ->dateTime(),
                Infolists\Components\TextEntry::make('receipt_path')
                    ->label('Receipt')
                    ->url(fn ($state) => $state ? '/storage/' . $state : null)
                    ->openUrlInNewTab()
                    ->formatStateUsing(fn ($state) => $state ? 'View Receipt' : 'No receipt'),
                Infolists\Components\TextEntry::make('delivery_image_path')
                    ->label('Delivery Image')
                    ->url(fn ($state) => $state ? '/storage/' . $state : null)
                    ->openUrlInNewTab()
                    ->formatStateUsing(fn ($state) => $state ? 'View Image' : 'No image'),
            ]);
    }
} 