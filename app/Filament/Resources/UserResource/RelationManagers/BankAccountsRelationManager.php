<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class BankAccountsRelationManager extends RelationManager
{
    protected static string $relationship = 'bankAccounts';

    protected static ?string $title = 'Bank Accounts';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('account_name')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('bank_name')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('iban')
                    ->label('IBAN')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('swift_code')
                    ->label('SWIFT Code')
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('country_code')
                    ->label('Country Code')
                    ->maxLength(2),
                
                Forms\Components\Textarea::make('additional_info')
                    ->label('Additional Information')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('account_name')
            ->columns([
                Tables\Columns\TextColumn::make('account_name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('bank_name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('iban')
                    ->label('IBAN')
                    ->formatStateUsing(fn (string $state): string => 
                        chunk_split($state, 4, ' ')
                    )
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('swift_code')
                    ->label('SWIFT Code')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('country_code')
                    ->label('Country'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('has_swift')
                    ->label('Has SWIFT Code')
                    ->query(fn ($query) => $query->whereNotNull('swift_code')),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
} 