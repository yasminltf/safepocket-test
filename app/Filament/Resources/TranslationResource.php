<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TranslationResource\Pages;
use App\Models\Translation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Cache;
// use Illuminate\Support\Facades\Artisan; // No longer needed - system cache clearing removed

class TranslationResource extends Resource
{
    protected static ?string $model = Translation::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Translation Manager';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Translation Details')
                    ->schema([
                        Select::make('locale')
                            ->label('Language')
                            ->options([
                                'en' => 'English',
                                'et' => 'Estonian',
                                'ru' => 'Russian',
                            ])
                            ->required()
                            ->searchable(),

                        TextInput::make('key')
                            ->label('Translation Key')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Use dot notation (e.g., menu.title)'),

                        Textarea::make('value')
                            ->label('Translation Value')
                            ->required()
                            ->rows(3)
                            ->maxLength(65535),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Inactive translations will not be loaded'),

                        Toggle::make('is_manual')
                            ->label('Manually Modified')
                            ->default(false)
                            ->helperText('Manually modified translations will not be overwritten by imports'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('locale')
                    ->label('Language')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en' => 'success',
                        'et' => 'warning',
                        'ru' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en' => 'English',
                        'et' => 'Estonian',
                        'ru' => 'Russian',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('key')
                    ->label('Key')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->fontFamily('mono')
                    ->limit(50),

                Tables\Columns\TextInputColumn::make('value')
                    ->label('Value')
                    ->searchable()
                    ->rules(['required', 'max:65535'])
                    ->afterStateUpdated(function (Translation $record, $state) {
                        $record->update([
                            'value' => $state,
                            'is_manual' => true // Mark as manually modified
                        ]);
                        
                        // Clear cache after inline edit
                        Translation::clearCache($record->locale);
                        Cache::forget("api_translations_{$record->locale}");
                        
                        Notification::make()
                            ->title('Translation updated')
                            ->body('Value updated and marked as manually modified')
                            ->success()
                            ->send();
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_manual')
                    ->label('Manual')
                    ->boolean()
                    ->sortable()
                    ->tooltip('Indicates if this translation was manually modified and should not be overwritten by imports'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('locale')
                    ->label('Language')
                    ->options([
                        'en' => 'English',
                        'et' => 'Estonian',
                        'ru' => 'Russian',
                    ]),

                Filter::make('is_active')
                    ->label('Active Only')
                    ->query(fn (Builder $query): Builder => $query->where('is_active', true))
                    ->toggle(),

                Filter::make('is_manual')
                    ->label('Manually Modified')
                    ->query(fn (Builder $query): Builder => $query->where('is_manual', true))
                    ->toggle(),
            ])
            ->headerActions([
                Action::make('clear_all_translation_cache')
                    ->label('Clear Translation Cache')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(function () {
                        Translation::clearAllCache();
                        // Cache::forget('api_translations_en');
                        // Cache::forget('api_translations_et');
                        // Cache::forget('api_translations_ru');
                        // Cache::forget('api_translations_lv');
                        // Cache::forget('api_translations_lt');

                        Notification::make()
                            ->title('Translation cache cleared')
                            ->body('All translation caches have been cleared')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation(),

                // clear_all_caches action removed - system cache clearing disabled
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->after(function (Translation $record) {
                            // Mark as manually modified
                            $record->update(['is_manual' => true]);
                            
                            // Clear cache after edit
                            Translation::clearCache($record->locale);
                            Cache::forget("api_translations_{$record->locale}");

                            Notification::make()
                                ->title('Translation updated')
                                ->body('Translation marked as manually modified')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\DeleteAction::make()
                        ->after(function (Translation $record) {
                            // Clear cache after delete
                            Translation::clearCache($record->locale);
                            Cache::forget("api_translations_{$record->locale}");
                        }),

                    Action::make('clear_cache')
                        ->label('Clear Cache')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->action(function (Translation $record) {
                            Translation::clearCache($record->locale);
                            Cache::forget("api_translations_{$record->locale}");

                            Notification::make()
                                ->title('Cache cleared')
                                ->body("Translation cache cleared for {$record->locale} language")
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation(),

                    Action::make('clear_all_cache')
                        ->label('Clear All Cache')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->action(function () {
                            Translation::clearAllCache();
                            Cache::forget('api_translations_en');
                            Cache::forget('api_translations_et');
                            Cache::forget('api_translations_ru');

                            Notification::make()
                                ->title('All caches cleared')
                                ->body('Translation cache cleared for all languages')
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function () {
                            // Clear all caches after bulk delete
                            Translation::clearAllCache();
                            Cache::forget('api_translations_en');
                            Cache::forget('api_translations_et');
                            Cache::forget('api_translations_ru');
                        }),

                    Tables\Actions\BulkAction::make('toggle_active')
                        ->label('Toggle Active Status')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update(['is_active' => !$record->is_active]);
                            }

                            // Clear all caches
                            Translation::clearAllCache();
                            Cache::forget('api_translations_en');
                            Cache::forget('api_translations_et');
                            Cache::forget('api_translations_ru');
                        })
                        ->requiresConfirmation(),

                    Tables\Actions\BulkAction::make('clear_all_cache')
                        ->label('Clear All Cache')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->action(function () {
                            Translation::clearAllCache();
                            Cache::forget('api_translations_en');
                            Cache::forget('api_translations_et');
                            Cache::forget('api_translations_ru');

                            Notification::make()
                                ->title('All caches cleared')
                                ->body('Translation cache cleared for all languages')
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('language', 'asc')
            ->defaultSort('key', 'asc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Translation Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('language')
                            ->label('Language')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'en' => 'success',
                                'et' => 'warning',
                                'ru' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'en' => 'English',
                                'et' => 'Estonian',
                                'ru' => 'Russian',
                                default => $state,
                            }),

                        Infolists\Components\TextEntry::make('key')
                            ->label('Key')
                            ->fontFamily('mono'),

                        Infolists\Components\TextEntry::make('value')
                            ->label('Value')
                            ->markdown(),



                        Infolists\Components\IconEntry::make('is_active')
                            ->label('Active')
                            ->boolean(),

                        Infolists\Components\IconEntry::make('is_manual')
                            ->label('Manually Modified')
                            ->boolean(),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTranslations::route('/'),
            // 'create' => Pages\CreateTranslation::route('/create'), // Create page disabled
            'edit' => Pages\EditTranslation::route('/{record}/edit'),
        ];
    }
}
