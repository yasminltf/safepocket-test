<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyBankAccountResource\Pages;
use App\Models\CompanyBankAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\CheckboxList;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;

class CompanyBankAccountResource extends Resource
{
    protected static ?string $model = CompanyBankAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Company Bank Accounts';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Company Bank Account';

    protected static ?string $pluralModelLabel = 'Company Bank Accounts';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        // Left Column - Basic Information
                        Section::make('Basic Information')
                            ->schema([
                                TextInput::make('account_name')
                                    ->label('Account Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('A descriptive name for this account'),
                                TextInput::make('account_number')
                                    ->label('Account Number')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('bank_name')
                                    ->label('Bank Name')
                                    ->required()
                                    ->maxLength(255),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('bank_code')
                                            ->label('SWIFT/BIC Code')
                                            ->maxLength(255),
                                        TextInput::make('iban')
                                            ->label('IBAN')
                                            ->maxLength(255),
                                    ]),
                                TextInput::make('routing_number')
                                    ->label('Routing Number (US)')
                                    ->maxLength(255)
                                    ->helperText('For US banks only'),
                                Select::make('currency')
                                    ->label('Currency')
                                    ->options([
                                        'EUR' => 'Euro (EUR)',
                                        'USD' => 'US Dollar (USD)',
                                        'GBP' => 'British Pound (GBP)',
                                        'SEK' => 'Swedish Krona (SEK)',
                                        'NOK' => 'Norwegian Krone (NOK)',
                                        'DKK' => 'Danish Krone (DKK)',
                                    ])
                                    ->default('EUR')
                                    ->required(),
                            ])
                            ->columnSpan(1),

                        // Right Column - Account Details
                        Section::make('Account Details')
                            ->schema([
                                Select::make('account_type')
                                    ->label('Account Type')
                                    ->options([
                                        'checking' => 'Checking Account',
                                        'savings' => 'Savings Account',
                                        'business' => 'Business Account',
                                        'investment' => 'Investment Account',
                                    ])
                                    ->default('checking')
                                    ->required(),
                                TextInput::make('account_holder_name')
                                    ->label('Account Holder Name')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('account_holder_address')
                                    ->label('Account Holder Address')
                                    ->rows(2),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('account_holder_city')
                                            ->label('City')
                                            ->maxLength(255),
                                        TextInput::make('account_holder_country')
                                            ->label('Country')
                                            ->maxLength(255),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),

                // Bank Contact Information
                Section::make('Bank Contact Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('bank_address')
                                    ->label('Bank Address')
                                    ->maxLength(255),
                                TextInput::make('bank_city')
                                    ->label('Bank City')
                                    ->maxLength(255),
                                TextInput::make('bank_country')
                                    ->label('Bank Country')
                                    ->maxLength(255),
                                TextInput::make('bank_phone')
                                    ->label('Bank Phone')
                                    ->tel()
                                    ->maxLength(255),
                                TextInput::make('bank_website')
                                    ->label('Bank Website')
                                    ->url()
                                    ->maxLength(255),
                            ]),
                    ]),

                Grid::make(2)
                    ->schema([
                        // Left Column - Account Status
                        Section::make('Account Status & Settings')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true),
                                        Toggle::make('is_primary')
                                            ->label('Primary Account')
                                            ->default(false)
                                            ->helperText('Only one account can be primary'),
                                    ]),
                                CheckboxList::make('account_purposes')
                                    ->label('Account Purposes')
                                    ->options([
                                        'deposits' => 'Accept Deposits',
                                        'withdrawals' => 'Process Withdrawals',
                                        'refunds' => 'Process Refunds',
                                    ])
                                    ->default(['deposits', 'withdrawals', 'refunds'])
                                    ->columns(3),
                            ])
                            ->columnSpan(1),

                        // Right Column - Limits
                        Section::make('Transfer Limits')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('minimum_transfer_amount')
                                            ->label('Minimum Transfer Amount')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€'),
                                        TextInput::make('maximum_transfer_amount')
                                            ->label('Maximum Transfer Amount')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€'),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('daily_transfer_limit')
                                            ->label('Daily Transfer Limit')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€'),
                                        TextInput::make('monthly_transfer_limit')
                                            ->label('Monthly Transfer Limit')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),

                Grid::make(2)
                    ->schema([
                        // Left Column - Processing Times
                        Section::make('Processing Times')
                            ->schema([
                                TextInput::make('processing_time_hours')
                                    ->label('Processing Time (Hours)')
                                    ->numeric()
                                    ->default(24)
                                    ->minValue(1),
                                CheckboxList::make('processing_days')
                                    ->label('Processing Days')
                                    ->options([
                                        0 => 'Sunday',
                                        1 => 'Monday',
                                        2 => 'Tuesday',
                                        3 => 'Wednesday',
                                        4 => 'Thursday',
                                        5 => 'Friday',
                                        6 => 'Saturday',
                                    ])
                                    ->default([1, 2, 3, 4, 5])
                                    ->columns(2),
                            ])
                            ->columnSpan(1),

                        // Right Column - Fees
                        Section::make('Fees')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('transfer_fee_fixed')
                                            ->label('Fixed Transfer Fee')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€')
                                            ->default(0.00),
                                        TextInput::make('transfer_fee_percentage')
                                            ->label('Transfer Fee (%)')
                                            ->numeric()
                                            ->step(0.01)
                                            ->suffix('%')
                                            ->default(0.00),
                                    ]),
                                TextInput::make('monthly_maintenance_fee')
                                    ->label('Monthly Maintenance Fee')
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('€')
                                    ->default(0.00),
                            ])
                            ->columnSpan(1),
                    ]),

                // Additional Information
                Section::make('Additional Information')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->helperText('Internal notes about this account'),
                        Textarea::make('special_instructions')
                            ->label('Special Instructions')
                            ->rows(3)
                            ->helperText('Special instructions for processing transfers'),
                        KeyValue::make('metadata')
                            ->label('Additional Metadata')
                            ->keyLabel('Key')
                            ->valueLabel('Value')
                            ->helperText('Store additional bank-specific data'),
                    ]),

                // Audit Fields
                Section::make('Audit Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('created_by')
                                    ->label('Created By')
                                    ->maxLength(255),
                                TextInput::make('updated_by')
                                    ->label('Updated By')
                                    ->maxLength(255),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('account_name')
                    ->label('Account Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('bank_name')
                    ->label('Bank Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('account_number')
                    ->label('Account Number')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => substr($state, 0, 4) . '****' . substr($state, -4)),
                TextColumn::make('currency')
                    ->label('Currency')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (CompanyBankAccount $record): string => match ($record->status_display) {
                        'Primary' => 'success',
                        'Active' => 'info',
                        'Inactive' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (CompanyBankAccount $record): string => $record->status_display),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('account_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                TextColumn::make('last_used_at')
                    ->label('Last Used')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
                TernaryFilter::make('is_primary')
                    ->label('Primary Account'),
                SelectFilter::make('currency')
                    ->options([
                        'EUR' => 'Euro',
                        'USD' => 'US Dollar',
                        'GBP' => 'British Pound',
                        'SEK' => 'Swedish Krona',
                        'NOK' => 'Norwegian Krone',
                        'DKK' => 'Danish Krone',
                    ]),
                SelectFilter::make('account_type')
                    ->options([
                        'checking' => 'Checking Account',
                        'savings' => 'Savings Account',
                        'business' => 'Business Account',
                        'investment' => 'Investment Account',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('set_primary')
                    ->label('Set as Primary')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(fn (CompanyBankAccount $record) => $record->setAsPrimary())
                    ->visible(fn (CompanyBankAccount $record) => !$record->is_primary),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('is_primary', 'desc')
            ->defaultSort('account_name', 'asc');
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
            'index' => Pages\ListCompanyBankAccounts::route('/'),
            'create' => Pages\CreateCompanyBankAccount::route('/create'),
            'edit' => Pages\EditCompanyBankAccount::route('/{record}/edit'),
        ];
    }
}
