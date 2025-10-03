<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisputeMessageResource\Pages;
use App\Filament\Resources\DisputeMessageResource\RelationManagers;
use App\Models\DisputeMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DisputeMessageResource extends Resource
{
    protected static ?string $model = DisputeMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('transaction_type')
                    ->label('Transaction Type')
                    ->options([
                        'product' => 'Product',
                        'service' => 'Service',
                    ])
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('user_role')
                    ->label('User Role')
                    ->options([
                        'buyer' => 'Buyer',
                        'seller' => 'Seller',
                        'client' => 'Client',
                        'service_provider' => 'Service Provider',
                    ])
                    ->required()
                    ->native(false),

                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Short title for the dispute message'),

                Forms\Components\Textarea::make('content')
                    ->label('Message Content')
                    ->required()
                    ->rows(4)
                    ->helperText('The actual message content that will be shown to users'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Whether this message template is available for selection'),

                Forms\Components\TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Order in which messages appear (lower numbers first)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_type')
                    ->label('Transaction Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'product' => 'success',
                        'service' => 'info',
                    }),

                Tables\Columns\TextColumn::make('user_role')
                    ->label('User Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'buyer', 'client' => 'warning',
                        'seller', 'service_provider' => 'primary',
                    }),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('content')
                    ->label('Content')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Sort Order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_type')
                    ->label('Transaction Type')
                    ->options([
                        'product' => 'Product',
                        'service' => 'Service',
                    ]),

                Tables\Filters\SelectFilter::make('user_role')
                    ->label('User Role')
                    ->options([
                        'buyer' => 'Buyer',
                        'seller' => 'Seller',
                        'client' => 'Client',
                        'service_provider' => 'Service Provider',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check')
                        ->action(fn ($records) => $records->each->update(['is_active' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-mark')
                        ->action(fn ($records) => $records->each->update(['is_active' => false]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TranslationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDisputeMessages::route('/'),
            'create' => Pages\CreateDisputeMessage::route('/create'),
            'edit' => Pages\EditDisputeMessage::route('/{record}/edit'),
        ];
    }
}
