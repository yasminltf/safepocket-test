<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LanguageResource\Pages;
use App\Filament\Resources\LanguageResource\RelationManagers;
use App\Models\Language;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\File;

class LanguageResource extends Resource
{
    protected static ?string $model = Language::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        $englishTranslations = self::getLanguageFileContent('en');
        $languagesCount = Language::count();

        return $form
            ->schema([
                Grid::make(4)->schema([
                    TextInput::make('name')->label('language name')->placeholder('Estonian')->required(),
                    TextInput::make('key')->label('language key')->placeholder('en')->required(),
                    Toggle::make('active')->label('should be available to users?'),
                    TextInput::make('order')->numeric()->step(1)->default($languagesCount + 1),
                ]),
                Grid::make(2)->schema([
                    Textarea::make('en_translations')
                        ->label('En translations')
                        ->placeholder('English translation file content')
                        ->default($englishTranslations)
                        ->afterStateHydrated(fn($set) => $set('en_translations', $englishTranslations))
                        ->visibleOn(['create', 'edit']),

                    Textarea::make('newlang_translations')
                        ->label('New lang translations')
                        ->afterStateHydrated(function ($set, $get, $record) {
                            if ($record) {
                                $content = self::getLanguageFileContent($record->key);

                                $set('newlang_translations', $content);
                                $set('original_newlang_translations', $content);
                            }
                        })
                        ->placeholder('Paste the language translation file content here')
                        ->visibleOn(['create', 'edit']),

                    Hidden::make('original_newlang_translations'),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order')->sortable(),
                TextColumn::make('name')->sortable(),
                TextColumn::make('key')->sortable(),
                IconColumn::make('active')
            ])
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
            'index' => Pages\ListLanguages::route('/'),
            'create' => Pages\CreateLanguage::route('/create'),
            'edit' => Pages\EditLanguage::route('/{record}/edit'),
        ];
    }

    public static function getLanguageFileContent(string $key): string
    {
        $path = resource_path("js/lang/{$key}.js");

        return File::exists($path) ? File::get($path) : '';
    }
}
