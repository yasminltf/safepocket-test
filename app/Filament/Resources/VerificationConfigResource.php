<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VerificationConfigResource\Pages;
use App\Models\VerificationConfig;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

class VerificationConfigResource extends Resource
{
    protected static ?string $model = VerificationConfig::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'System Configuration';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('level')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->helperText('Unique identifier for this verification level'),
                        
                        TextInput::make('name')
                            ->required()
                            ->maxLength(100)
                            ->helperText('Display name for this verification level'),
                        
                        Textarea::make('description')
                            ->maxLength(500)
                            ->rows(3)
                            ->helperText('Description of what this level provides'),
                        
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Order in which levels are displayed'),
                        
                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Whether this verification level is active'),
                    ])
                    ->columns(2),

                Section::make('Transaction Limits')
                    ->schema([
                        TextInput::make('max_transaction_amount')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->required()
                            ->helperText('Maximum transaction amount allowed for this level'),
                        
                        TextInput::make('max_open_transactions')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->helperText('Maximum number of open transactions allowed'),
                        
                        TextInput::make('commission_rate')
                            ->numeric()
                            ->step(0.001)
                            ->suffix('%')
                            ->default(2.5)
                            ->helperText('Commission rate for this level (as percentage)'),
                    ])
                    ->columns(3),

                Section::make('Permissions')
                    ->schema([
                        Toggle::make('can_create_transactions')
                            ->default(true)
                            ->helperText('Can create new transactions'),
                        
                        Toggle::make('can_join_transactions')
                            ->default(true)
                            ->helperText('Can join existing transactions'),
                        
                        Toggle::make('can_withdraw_funds')
                            ->default(false)
                            ->helperText('Can withdraw funds from wallet'),
                    ])
                    ->columns(3),

                Section::make('Verification Requirements')
                    ->schema([
                        Toggle::make('requires_biometric')
                            ->default(false)
                            ->helperText('Requires biometric verification'),
                        
                        Toggle::make('requires_bank_account')
                            ->default(false)
                            ->helperText('Requires verified bank account'),
                        
                        Toggle::make('requires_address_verification')
                            ->default(false)
                            ->helperText('Requires address verification'),
                        
                        Toggle::make('requires_id_verification')
                            ->default(false)
                            ->helperText('Requires ID document verification'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('level')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basic' => 'gray',
                        'intermediate' => 'warning',
                        'advanced' => 'success',
                        'trusted_merchant' => 'purple',
                        default => 'gray',
                    }),
                
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('max_transaction_amount')
                    ->money('EUR')
                    ->sortable(),
                
                TextColumn::make('max_open_transactions')
                    ->numeric()
                    ->sortable(),
                
                TextColumn::make('commission_rate')
                    ->formatStateUsing(fn ($state) => number_format($state * 100, 1) . '%')
                    ->sortable(),
                
                ToggleColumn::make('is_active')
                    ->label('Active'),
                
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->defaultSort('level');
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
            'index' => Pages\ListVerificationConfigs::route('/'),
            'create' => Pages\CreateVerificationConfig::route('/create'),
            'edit' => Pages\EditVerificationConfig::route('/{record}/edit'),
            'view' => Pages\ViewVerificationConfig::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }
}
