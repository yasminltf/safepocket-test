<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancialSettingsResource\Pages;
use App\Models\FinancialSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FinancialSettingsResource extends Resource
{
    protected static ?string $model = FinancialSettings::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationGroup = 'Financial';

    protected static ?string $navigationLabel = 'Fee Settings';

    protected static ?string $modelLabel = 'Financial Setting';

    protected static ?string $pluralModelLabel = 'Financial Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Deposit Fee Settings')
                    ->description('Configure fees for different deposit methods')
                    ->schema([
                        Forms\Components\Fieldset::make('Online Banking Fees')
                            ->schema([
                                Forms\Components\TextInput::make('online_banking_fee_before')
                                    ->label('Fee Before (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(3.00)
                                    ->helperText('Fee shown with strikethrough'),

                                Forms\Components\TextInput::make('online_banking_fee_after')
                                    ->label('Fee After (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(0.00)
                                    ->helperText('Actual fee charged'),
                            ])
                            ->columns(2),

                        Forms\Components\Fieldset::make('Card Payment Fees')
                            ->schema([
                                Forms\Components\TextInput::make('card_fee_before')
                                    ->label('Fee Before (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(3.00)
                                    ->helperText('Fee shown with strikethrough'),

                                Forms\Components\TextInput::make('card_fee_after')
                                    ->label('Fee After (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(0.00)
                                    ->helperText('Actual fee charged'),
                            ])
                            ->columns(2),

                        Forms\Components\Fieldset::make('Invoice Payment Fees')
                            ->schema([
                                Forms\Components\TextInput::make('invoice_fee_before')
                                    ->label('Fee Before (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(0.00)
                                    ->helperText('Fee shown with strikethrough'),

                                Forms\Components\TextInput::make('invoice_fee_after')
                                    ->label('Fee After (€)')
                                    ->numeric()
                                    ->prefix('€')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999.99)
                                    ->required()
                                    ->default(0.00)
                                    ->helperText('Actual fee charged'),
                            ])
                            ->columns(2),
                    ]),

                Forms\Components\Section::make('Withdraw Fee Settings')
                    ->description('Configure fees for withdraw operations')
                    ->schema([
                        Forms\Components\TextInput::make('withdraw_fee_before')
                            ->label('Withdraw Fee Before (€)')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(999.99)
                            ->required()
                            ->default(3.00)
                            ->helperText('Fee applied before the threshold amount'),

                        Forms\Components\TextInput::make('withdraw_fee_after')
                            ->label('Withdraw Fee After (€)')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(999.99)
                            ->required()
                            ->default(0.00)
                            ->helperText('Fee applied after the threshold amount'),
                    ])
                    ->columns(2),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active settings will be used by the application'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('online_banking_fee_before')
                    ->label('Online Banking Fee (Before)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('online_banking_fee_after')
                    ->label('Online Banking Fee (After)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('card_fee_before')
                    ->label('Card Fee (Before)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('card_fee_after')
                    ->label('Card Fee (After)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('invoice_fee_before')
                    ->label('Invoice Fee (Before)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('invoice_fee_after')
                    ->label('Invoice Fee (After)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('withdraw_fee_before')
                    ->label('Withdraw Fee (Before)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('withdraw_fee_after')
                    ->label('Withdraw Fee (After)')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListFinancialSettings::route('/'),
            'create' => Pages\CreateFinancialSettings::route('/create'),
            'edit' => Pages\EditFinancialSettings::route('/{record}/edit'),
        ];
    }
}
