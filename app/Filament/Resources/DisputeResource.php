<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisputeResource\Pages;
use App\Filament\Resources\DisputeResource\RelationManagers;
use App\Models\Dispute;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Enums\FontWeight;

class DisputeResource extends Resource
{
    protected static ?string $model = Dispute::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Transaction Management';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'open')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Dispute Information')
                    ->schema([
                        Forms\Components\Select::make('transaction_id')
                            ->relationship('transaction', 'id')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('initiated_by')
                            ->relationship('initiatedBy', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('assigned_admin_id')
                            ->label('Assigned Admin')
                            ->relationship('assignedAdmin', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'open' => 'Open',
                                'in_progress' => 'In Progress',
                                'resolved' => 'Resolved',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required(),

                        Forms\Components\Textarea::make('reason')
                            ->required()
                            ->rows(3),

                        Forms\Components\Textarea::make('resolution')
                            ->rows(3),

                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Admin Notes')
                            ->rows(3),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('transaction.id')
                    ->label('Transaction ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('transaction.product.title')
                    ->label('Product')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\TextColumn::make('initiatedBy.name')
                    ->label('Initiated By')
                    ->searchable()
                    ->getStateUsing(fn($record) => $record->initiatedBy?->name()),

                Tables\Columns\TextColumn::make('assignedAdmin.name')
                    ->label('Assigned Admin')
                    ->searchable()
                    ->getStateUsing(fn($record) => $record->assignedAdmin?->name() ?? 'Unassigned'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state)))
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'warning',
                        'in_progress' => 'info',
                        'resolved' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('reason')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('assigned_admin_id')
                    ->label('Assigned Admin')
                    ->relationship('assignedAdmin', 'name')
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('manage')
                    ->label('Manage Chat')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('primary')
                    ->url(fn (Dispute $record): string => route('admin.disputes.manage-chat', ['disputeId' => $record->id])),
                
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Dispute Overview')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('id')
                                    ->label('Dispute ID')
                                    ->weight(FontWeight::Bold),
                                
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'open' => 'warning',
                                        'in_progress' => 'info',
                                        'resolved' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'gray',
                                    }),

                                Infolists\Components\TextEntry::make('transaction.id')
                                    ->label('Transaction ID'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->dateTime(),
                            ]),
                    ]),

                Infolists\Components\Section::make('Participants')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('initiatedBy.name')
                                    ->label('Initiated By')
                                    ->getStateUsing(fn($record) => $record->initiatedBy?->name()),

                                Infolists\Components\TextEntry::make('transaction.buyer.name')
                                    ->label('Buyer')
                                    ->getStateUsing(fn($record) => $record->transaction?->buyer?->name()),

                                Infolists\Components\TextEntry::make('transaction.seller.name')
                                    ->label('Seller')
                                    ->getStateUsing(fn($record) => $record->transaction?->seller?->name()),
                            ]),
                    ]),

                Infolists\Components\Section::make('Dispute Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('reason')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('resolution')
                            ->columnSpanFull()
                            ->visible(fn($record) => !empty($record->resolution)),

                        Infolists\Components\TextEntry::make('admin_notes')
                            ->label('Admin Notes')
                            ->columnSpanFull()
                            ->visible(fn($record) => !empty($record->admin_notes)),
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
            'index' => Pages\ListDisputes::route('/'),
            'create' => Pages\CreateDispute::route('/create'),
            'edit' => Pages\EditDispute::route('/{record}/edit'),
        ];
    }
}
