<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProblemReportResource\Pages;
use App\Models\ProblemReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Storage;

class ProblemReportResource extends Resource
{
    protected static ?string $model = ProblemReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Support';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Report Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->disabled(),

                        Forms\Components\Textarea::make('problem_text')
                            ->label('Problem Description')
                            ->required()
                            ->columnSpanFull()
                            ->disabled()
                            ->rows(5),

                        Forms\Components\Textarea::make('how_to_replicate')
                            ->label('How to Replicate')
                            ->columnSpanFull()
                            ->disabled()
                            ->rows(3),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Admin Actions')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(ProblemReport::getStatuses())
                            ->required(),

                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Admin Notes')
                            ->placeholder('Add notes about this report...')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('problem_text')
                    ->label('Problem')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->problem_text)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewed' => 'info',
                        'resolved' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('files_count')
                    ->label('Files')
                    ->getStateUsing(fn ($record) => $record->files ? count($record->files) : 0)
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ProblemReport::getStatuses()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('mark_reviewed')
                    ->label('Mark Reviewed')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (ProblemReport $record): bool => $record->status === 'pending')
                    ->action(function (ProblemReport $record): void {
                        $record->update(['status' => 'reviewed']);
                    })
                    ->requiresConfirmation(),
                Tables\Actions\Action::make('mark_resolved')
                    ->label('Mark Resolved')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ProblemReport $record): bool => in_array($record->status, ['pending', 'reviewed']))
                    ->action(function (ProblemReport $record): void {
                        $record->update(['status' => 'resolved']);
                    })
                    ->requiresConfirmation(),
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
                Infolists\Components\Section::make('Report Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('Report ID'),

                        Infolists\Components\TextEntry::make('name')
                            ->weight(FontWeight::Bold),

                        Infolists\Components\TextEntry::make('email')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'reviewed' => 'info',
                                'resolved' => 'success',
                                default => 'gray',
                            }),

                        Infolists\Components\TextEntry::make('created_at')
                            ->dateTime(),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->dateTime(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Problem Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('problem_text')
                            ->label('Problem Description')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('how_to_replicate')
                            ->label('How to Replicate')
                            ->columnSpanFull()
                            ->placeholder('Not provided'),
                    ]),

                Infolists\Components\Section::make('Attachments')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('files')
                            ->schema([
                                Infolists\Components\TextEntry::make('original_name')
                                    ->label('File Name'),
                                Infolists\Components\TextEntry::make('mime_type')
                                    ->label('Type'),
                                Infolists\Components\TextEntry::make('size')
                                    ->label('Size')
                                    ->formatStateUsing(fn ($state) => self::formatFileSize($state)),
                                Infolists\Components\TextEntry::make('path')
                                    ->label('Download')
                                    ->formatStateUsing(fn () => 'Download')
                                    ->url(fn ($state) => Storage::disk('hetzner')->temporaryUrl($state, now()->addMinutes(30)))
                                    ->openUrlInNewTab(),
                            ])
                            ->columns(4)
                            ->columnSpanFull()
                            ->visible(fn ($record) => !empty($record->files)),
                        Infolists\Components\TextEntry::make('no_files')
                            ->label('')
                            ->default('No files attached')
                            ->visible(fn ($record) => empty($record->files)),
                    ]),

                Infolists\Components\Section::make('Admin Notes')
                    ->schema([
                        Infolists\Components\TextEntry::make('admin_notes')
                            ->label('')
                            ->placeholder('No admin notes yet')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    protected static function formatFileSize($bytes): string
    {
        if (!$bytes) return '0 B';
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1024 * 1024) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / (1024 * 1024), 1) . ' MB';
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
            'index' => Pages\ListProblemReports::route('/'),
            'view' => Pages\ViewProblemReport::route('/{record}'),
            'edit' => Pages\EditProblemReport::route('/{record}/edit'),
        ];
    }
}
