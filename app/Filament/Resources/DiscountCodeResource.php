<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiscountCodeResource\Pages;
use App\Models\DiscountCode;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class DiscountCodeResource extends Resource
{
    protected static ?string $model = DiscountCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Discount Codes';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Basic Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('code')
                                    ->label('Code')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->helperText('Code will be auto-generated')
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('code', strtoupper(Str::random(8)));
                                    }),
                            ]),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->maxLength(500),
                        Grid::make(2)
                            ->schema([
                                Select::make('type')
                                    ->label('Type')
                                    ->options([
                                        'time_based' => 'Time Based',
                                        'count_based' => 'Count Based',
                                    ])
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('max_usage_count', null);
                                        $set('valid_from', null);
                                        $set('valid_until', null);
                                        $set('user_id', null);
                                        $set('assigned_user_ids', null);
                                    }),
                                TextInput::make('discount_percentage')
                                    ->label('Discount Percentage')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%'),
                            ]),
                    ]),

                Section::make('Time-Based Settings')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('valid_from')
                                    ->label('Valid From')
                                    ->visible(fn (Get $get): bool => $get('type') === 'time_based'),
                                DateTimePicker::make('valid_until')
                                    ->label('Valid Until')
                                    ->visible(fn (Get $get): bool => $get('type') === 'time_based')
                                    ->after('valid_from'),
                            ]),
                        // User assignment removed - use notifications instead
                        // Users will be notified about discount codes through the notification system
                    ])
                    ->visible(fn (Get $get): bool => $get('type') === 'time_based'),

                Section::make('Count-Based Settings')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('max_usage_count')
                                    ->label('Maximum Usage Count')
                                    ->numeric()
                                    ->required()
                                    ->minValue(1)
                                    ->visible(fn (Get $get): bool => $get('type') === 'count_based'),
                                // User assignment removed - use notifications instead
                                // Users will be notified about discount codes through the notification system
                            ]),
                    ])
                    ->visible(fn (Get $get): bool => $get('type') === 'count_based'),

                Section::make('Status')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'expired' => 'Expired',
                            ])
                            ->default('active')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->fontFamily('mono'),
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'time_based' => 'primary',
                        'count_based' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state))),
                TextColumn::make('discount_percentage')
                    ->label('Discount')
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'warning',
                        'expired' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('valid_until')
                    ->label('Valid Until')
                    ->dateTime()
                    ->sortable()
                    ->visible(fn (): bool => true),
                TextColumn::make('current_usage_count')
                    ->label('Used')
                    ->sortable()
                    ->visible(fn (): bool => true),
                TextColumn::make('claimed_count')
                    ->label('Claimed')
                    ->getStateUsing(function (DiscountCode $record): string {
                        $claimedBy = $record->claimed_by ?? [];
                        $count = count($claimedBy);
                        return $count > 0 ? $count : '0';
                    })
                    ->sortable()
                    ->badge()
                    ->color(function (string $state): string {
                        $count = (int) $state;
                        if ($count === 0) return 'gray';
                        if ($count <= 5) return 'success';
                        if ($count <= 20) return 'warning';
                        return 'danger';
                    }),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'time_based' => 'Time Based',
                        'count_based' => 'Count Based',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'expired' => 'Expired',
                    ]),
                Tables\Filters\Filter::make('valid_codes')
                    ->query(fn ($query) => $query->where('status', 'active')->where(function ($q) {
                        $q->whereNull('valid_until')->orWhere('valid_until', '>', now());
                    }))
                    ->label('Valid Codes Only'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

                Tables\Actions\Action::make('view_usages')
                    ->label('View Usages')
                    ->icon('heroicon-o-eye')
                    ->url(fn (DiscountCode $record): string => route('filament.admin.resources.discount-code-usages.index', ['tableFilters[discount_code_id][value]' => $record->id]))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListDiscountCodes::route('/'),
            'create' => Pages\CreateDiscountCode::route('/create'),
            'edit' => Pages\EditDiscountCode::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->withCount('usages');
    }
}
