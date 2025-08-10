<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimeOptionResource\Pages;
use App\Filament\Resources\TimeOptionResource\RelationManagers;
use App\Models\TimeOption;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TimeOptionResource extends Resource
{
    protected static ?string $model = TimeOption::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->options([
                        'delivery' => 'Delivery',
                        'confirm' => 'Confirm',
                        'payment_deadline' => 'Payment Deadline',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('value')
                    ->required(),
                Forms\Components\TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')->sortable(),
                Tables\Columns\TextColumn::make('value')->sortable(),
                Tables\Columns\TextColumn::make('order')->sortable(),
            ])
            ->defaultSort('type')
            ->defaultSort('order')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTimeOptions::route('/'),
            'create' => Pages\CreateTimeOption::route('/create'),
            'edit' => Pages\EditTimeOption::route('/{record}/edit'),
        ];
    }
}
