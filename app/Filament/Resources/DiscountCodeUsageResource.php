<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiscountCodeUsageResource\Pages;
use App\Models\DiscountCodeUsage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;

class DiscountCodeUsageResource extends Resource
{
    protected static ?string $model = DiscountCodeUsage::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-refund';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Discount Code Usages';

    protected static ?int $navigationSort = 11;

    protected static bool $shouldRegisterNavigation = false; // Hide from main navigation, only accessible via DiscountCode resource

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Usage Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('discount_code_id')
                                    ->label('Discount Code')
                                    ->relationship('discountCode', 'code')
                                    ->required()
                                    ->searchable(),
                                Select::make('user_id')
                                    ->label('User')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('original_amount')
                                    ->label('Original Amount')
                                    ->numeric()
                                    ->required()
                                    ->prefix('€'),
                                TextInput::make('discount_amount')
                                    ->label('Discount Amount')
                                    ->numeric()
                                    ->required()
                                    ->prefix('€'),
                            ]),
                        TextInput::make('final_amount')
                            ->label('Final Amount')
                            ->numeric()
                            ->required()
                            ->prefix('€'),
                        Select::make('transaction_id')
                            ->label('Transaction')
                            ->relationship('transaction', 'id')
                            ->searchable()
                            ->nullable(),
                        DateTimePicker::make('used_at')
                            ->label('Used At')
                            ->required()
                            ->default(now()),
                        Textarea::make('metadata')
                            ->label('Additional Data')
                            ->rows(3)
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('discountCode.code')
                    ->label('Discount Code')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono'),
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('original_amount')
                    ->label('Original Amount')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('discount_amount')
                    ->label('Discount')
                    ->money('EUR')
                    ->sortable()
                    ->color('success'),
                TextColumn::make('final_amount')
                    ->label('Final Amount')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('discount_percentage')
                    ->label('Discount %')
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('transaction_id')
                    ->label('Transaction ID')
                    ->sortable()
                    ->visible(fn (): bool => true),
                TextColumn::make('used_at')
                    ->label('Used At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('discount_code_id')
                    ->label('Discount Code')
                    ->relationship('discountCode', 'code')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable(),
                Tables\Filters\Filter::make('recent_usage')
                    ->query(fn ($query) => $query->where('used_at', '>=', now()->subDays(30)))
                    ->label('Recent Usage (30 days)'),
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
            ->defaultSort('used_at', 'desc');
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
            'index' => Pages\ListDiscountCodeUsages::route('/'),
            'create' => Pages\CreateDiscountCodeUsage::route('/create'),
            'edit' => Pages\EditDiscountCodeUsage::route('/{record}/edit'),
        ];
    }
}
