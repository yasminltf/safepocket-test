<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShippingCompanyResource\Pages;
use App\Filament\Resources\ShippingCompanyResource\RelationManagers;
use App\Models\ShippingCompany;
use App\Models\ShippingPackageSize;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShippingCompanyResource extends Resource
{
    protected static ?string $model = ShippingCompany::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('slug')->required(),
                Forms\Components\FileUpload::make('image')
                    ->label('Logo')
                    ->image()
                    ->directory('shipping-logos')
                    ->disk('public')
                    ->preserveFilenames(),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->label('Base Price (€)')
                    ->helperText('Base price when no package size is selected'),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->label('Sort Order')
                    ->helperText('Lower numbers appear first')
                    ->default(1),
                Forms\Components\TextInput::make('phone'),
                Forms\Components\TextInput::make('email'),
                Forms\Components\TextInput::make('website'),
                Forms\Components\Textarea::make('description'),
                Forms\Components\Toggle::make('is_active')->required(),
                Forms\Components\Toggle::make('requires_address')
                    ->label('Requires Address')
                    ->helperText('If disabled, users will select parcel machines instead of providing addresses')
                    ->default(true),
                Forms\Components\Toggle::make('shipping_fee_required')
                    ->label('Shipping Fee Required')
                    ->helperText('If disabled, shipping fee will default to 0')
                    ->default(true),
                Forms\Components\Toggle::make('delivery_time_required')
                    ->label('Delivery Time Required')
                    ->helperText('If disabled, users will not need to specify delivery time')
                    ->default(true),
                Forms\Components\Select::make('countries')
                    ->multiple()
                    ->relationship('countries', 'name', fn ($query) => $query->active())
                    ->preload()
                    ->searchable()
                    ->helperText('Select countries where this shipping company operates'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Sort Order')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')->label('Logo'),
                Tables\Columns\TextColumn::make('price'),
                Tables\Columns\TextColumn::make('countries.name')
                    ->label('Countries')
                    ->badge()
                    ->separator(','),
                Tables\Columns\TextColumn::make('parcelMachines_count')
                    ->label('Parcel Machines')
                    ->counts('parcelMachines')
                    ->badge()
                    ->color('info'),
                Tables\Columns\IconColumn::make('requires_address')
                    ->label('Address Required')
                    ->boolean(),
                Tables\Columns\IconColumn::make('shipping_fee_required')
                    ->label('Fee Required')
                    ->boolean(),
                Tables\Columns\IconColumn::make('delivery_time_required')
                    ->label('Time Required')
                    ->boolean(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('website'),
                Tables\Columns\TextColumn::make('description')->limit(30),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('manage_parcel_machines')
                    ->label('Manage Parcel Machines')
                    ->icon('heroicon-o-map-pin')
                    ->color('info')
                    ->url(fn ($record) => route('filament.admin.resources.shipping-companies.edit', ['record' => $record, 'activeRelationManager' => 1]))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PackageSizesRelationManager::class,
            RelationManagers\ParcelMachinesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShippingCompanies::route('/'),
            'create' => Pages\CreateShippingCompany::route('/create'),
            'edit' => Pages\EditShippingCompany::route('/{record}/edit'),
        ];
    }
}
