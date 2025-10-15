<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParcelMachineResource\Pages;
use App\Filament\Resources\ParcelMachineResource\RelationManagers;
use App\Models\ParcelMachine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ParcelMachineResource extends Resource
{
    protected static ?string $model = ParcelMachine::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('shipping_company_id')
                    ->relationship('shippingCompany', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('country_id')
                    ->relationship('country', 'name', fn ($query) => $query->active())
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('address')
                    ->required()
                    ->rows(3),
                Forms\Components\TextInput::make('city')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('zip')
                    ->maxLength(255),
                Forms\Components\TextInput::make('x_coordinate')
                    ->label('Longitude')
                    ->numeric()
                    ->step(0.0000001),
                Forms\Components\TextInput::make('y_coordinate')
                    ->label('Latitude')
                    ->numeric()
                    ->step(0.0000001),
                Forms\Components\Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shippingCompany.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('country.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('address')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('zip'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('shipping_company_id')
                    ->relationship('shippingCompany', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('country_id')
                    ->relationship('country', 'name', fn ($query) => $query->active())
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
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
            ->defaultSort('country_id', 'asc');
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
            'index' => Pages\ListParcelMachines::route('/'),
            'create' => Pages\CreateParcelMachine::route('/create'),
            'edit' => Pages\EditParcelMachine::route('/{record}/edit'),
        ];
    }
}