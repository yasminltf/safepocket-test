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
            ->headerActions([
                Tables\Actions\CreateAction::make(),
                Tables\Actions\Action::make('bulk_assign')
                    ->label('Bulk Assign by Country')
                    ->icon('heroicon-o-globe-alt')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('country_id')
                            ->label('Country')
                            ->relationship('country', 'name', fn ($query) => $query->active())
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('shipping_company_id')
                            ->label('Shipping Company')
                            ->relationship('shippingCompany', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Toggle::make('only_unassigned')
                            ->label('Only Unassigned Parcel Machines')
                            ->default(true)
                            ->helperText('If enabled, only assigns parcel machines that are not currently assigned to any shipping company'),
                    ])
                    ->action(function (array $data) {
                        $query = \App\Models\ParcelMachine::where('country_id', $data['country_id']);
                        
                        if ($data['only_unassigned']) {
                            $query->whereNull('shipping_company_id');
                        }
                        
                        $count = $query->update(['shipping_company_id' => $data['shipping_company_id']]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Bulk Assignment Complete')
                            ->body("Successfully assigned {$count} parcel machines to the selected shipping company.")
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('view_on_map')
                    ->label('View on Map')
                    ->icon('heroicon-o-map')
                    ->color('info')
                    ->url(function ($record) {
                        if ($record->x_coordinate && $record->y_coordinate) {
                            return "https://www.google.com/maps?q={$record->y_coordinate},{$record->x_coordinate}";
                        }
                        return null;
                    })
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->x_coordinate && $record->y_coordinate),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('assign_shipping_company')
                        ->label('Assign to Shipping Company')
                        ->icon('heroicon-o-link')
                        ->color('info')
                        ->form([
                            Forms\Components\Select::make('shipping_company_id')
                                ->label('Shipping Company')
                                ->relationship('shippingCompany', 'name')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->helperText('Select the shipping company to assign the selected parcel machines to'),
                        ])
                        ->action(function ($records, array $data) {
                            $records->each(function ($record) use ($data) {
                                $record->update(['shipping_company_id' => $data['shipping_company_id']]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('unassign_shipping_company')
                        ->label('Unassign from Shipping Company')
                        ->icon('heroicon-o-link-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['shipping_company_id' => null]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => true]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => false]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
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