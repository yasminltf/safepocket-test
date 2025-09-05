<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountingResource\Pages;
use App\Models\Transaction;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;

class AccountingResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Financial';

    protected static ?string $navigationLabel = 'Accounting';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Accounting Dashboard';

    protected static ?string $pluralModelLabel = 'Accounting';

    public static function getEloquentQuery(): Builder
    {
        // We don't need to return any query for the accounting dashboard
        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccountings::route('/'),
        ];
    }
}
