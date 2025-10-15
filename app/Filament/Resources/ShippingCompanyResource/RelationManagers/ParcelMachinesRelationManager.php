<?php

namespace App\Filament\Resources\ShippingCompanyResource\RelationManagers;

use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ParcelMachinesRelationManager extends RelationManager
{
    protected static string $relationship = 'parcelMachines';

    protected static ?string $title = 'Parcel Machines';

    protected static ?string $modelLabel = 'Parcel Machine';

    protected static ?string $pluralModelLabel = 'Parcel Machines';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('country_id')
                    ->label('Country')
                    ->relationship('country', 'name', fn ($query) => $query->active())
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('zip')
                    ->label('ZIP Code')
                    ->maxLength(10),
                Forms\Components\TextInput::make('name')
                    ->label('Parcel Machine Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('type')
                    ->label('Type')
                    ->maxLength(50),
                Forms\Components\TextInput::make('address')
                    ->label('Address')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('city')
                    ->label('City')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('state')
                    ->label('State/Region')
                    ->maxLength(100),
                Forms\Components\TextInput::make('country_code')
                    ->label('Country Code')
                    ->maxLength(3)
                    ->helperText('ISO country code (e.g., EE, LV, LT)'),
                Forms\Components\TextInput::make('x_coordinate')
                    ->label('X Coordinate (Longitude)')
                    ->numeric()
                    ->step(0.000001),
                Forms\Components\TextInput::make('y_coordinate')
                    ->label('Y Coordinate (Latitude)')
                    ->numeric()
                    ->step(0.000001),
                Forms\Components\Textarea::make('service_hours')
                    ->label('Service Hours')
                    ->rows(3)
                    ->helperText('Operating hours information'),
                Forms\Components\Textarea::make('comment_eng')
                    ->label('Comments (English)')
                    ->rows(3),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('country.name')
                    ->label('Country')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('zip')
                    ->label('ZIP')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('city')
                    ->label('City')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                    ->label('Address')
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 40 ? $state : null;
                    }),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terminal' => 'success',
                        'locker' => 'info',
                        'office' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'terminal' => 'Terminal',
                        'locker' => 'Locker',
                        'office' => 'Office',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only')
                    ->native(false),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        // Automatically set the shipping company ID
                        $data['shipping_company_id'] = $this->ownerRecord->id;
                        return $data;
                    }),
                Tables\Actions\Action::make('assign_existing')
                    ->label('Assign Existing Parcel Machine')
                    ->icon('heroicon-o-link')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('parcel_machine_id')
                            ->label('Select Parcel Machine')
                            ->options(function () {
                                return \App\Models\ParcelMachine::whereNull('shipping_company_id')
                                    ->orWhere('shipping_company_id', '!=', $this->ownerRecord->id)
                                    ->get()
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->helperText('Select a parcel machine that is not assigned to any shipping company or assigned to a different one'),
                    ])
                    ->action(function (array $data): void {
                        \App\Models\ParcelMachine::where('id', $data['parcel_machine_id'])
                            ->update(['shipping_company_id' => $this->ownerRecord->id]);
                    })
                    ->visible(fn () => \App\Models\ParcelMachine::whereNull('shipping_company_id')
                        ->orWhere('shipping_company_id', '!=', $this->ownerRecord->id)
                        ->exists()),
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
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => true]);
                            });
                        }),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => false]);
                            });
                        }),
                    Tables\Actions\BulkAction::make('unassign')
                        ->label('Unassign Selected')
                        ->icon('heroicon-o-link-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['shipping_company_id' => null]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('country.name')
            ->emptyStateHeading('No parcel machines')
            ->emptyStateDescription('Create your first parcel machine for this shipping company.')
            ->emptyStateIcon('heroicon-o-map-pin');
    }
}
