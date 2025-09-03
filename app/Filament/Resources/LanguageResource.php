<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LanguageResource\Pages;
use App\Filament\Resources\LanguageResource\RelationManagers;
use App\Models\Language;
use Filament\Forms;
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

    public static string $englishTranslations;

    public static function form(Form $form): Form
    {
        self::$englishTranslations = File::get(resource_path('js/lang/en.js'));

        return $form
            ->schema([
                Grid::make(3)->schema([
                    TextInput::make('name')->label('language name')->placeholder('Estonian')->required(),
                    TextInput::make('key')->label('language key')->placeholder('en')->required(),
                    Toggle::make('active')->label('should be available to users?')
                ]),
                Grid::make(2)->schema([
                    Textarea::make('en_translations')
                        ->label('En translations')
                        ->placeholder('English translation file content')
                        ->visibleOn('create')
                        ->default(self::$englishTranslations),

                    Textarea::make('newlang_translations')
                        ->label('New lang translations')
                        ->placeholder('Paste the language translation file content here')
                        ->visibleOn('create'),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
}
