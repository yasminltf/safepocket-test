<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserFeedbackResource\Pages;
use App\Models\UserFeedback;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserFeedbackResource extends Resource
{
    protected static ?string $model = UserFeedback::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Reviews';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('transaction_id')
                    ->relationship('transaction', 'id')
                    ->required()
                    ->label('Transaction ID'),
                
                Forms\Components\Select::make('reviewer_id')
                    ->relationship('reviewer', 'name')
                    ->required()
                    ->label('Reviewer'),
                
                Forms\Components\Select::make('reviewed_user_id')
                    ->relationship('reviewedUser', 'name')
                    ->required()
                    ->label('Reviewed User'),
                
                Forms\Components\Select::make('review_subject_id')
                    ->relationship('reviewSubject', 'name')
                    ->required()
                    ->label('Review Subject'),
                
                Forms\Components\TextInput::make('rating')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->required()
                    ->label('Rating (1-5)'),
                
                Forms\Components\Textarea::make('comment')
                    ->maxLength(1000)
                    ->label('Comment'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction.id')
                    ->label('Transaction ID')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->searchable()
                    ->sortable()
                    ->label('Reviewer'),
                
                Tables\Columns\TextColumn::make('reviewedUser.name')
                    ->searchable()
                    ->sortable()
                    ->label('Reviewed User'),
                
                Tables\Columns\TextColumn::make('reviewSubject.name')
                    ->label('Subject'),
                
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable()
                    ->label('Rating')
                    ->formatStateUsing(fn (int $state): string => str_repeat('⭐', $state)),
                
                Tables\Columns\TextColumn::make('comment')
                    ->limit(50)
                    ->label('Comment'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Created At'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('review_subject_id')
                    ->relationship('reviewSubject', 'name')
                    ->label('Review Subject'),
                
                Tables\Filters\SelectFilter::make('rating')
                    ->options([
                        1 => '1 Star',
                        2 => '2 Stars',
                        3 => '3 Stars',
                        4 => '4 Stars',
                        5 => '5 Stars',
                    ])
                    ->label('Rating'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListUserFeedback::route('/'),
            'create' => Pages\CreateUserFeedback::route('/create'),
            'edit' => Pages\EditUserFeedback::route('/{record}/edit'),
        ];
    }
}
