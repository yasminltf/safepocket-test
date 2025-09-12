<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvitationResource\Pages;
use App\Filament\Resources\InvitationResource\RelationManagers;
use App\Models\Invitation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Invitations';
    protected static ?string $pluralLabel = 'Invitations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // No create/edit via admin for logs
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('inviter.email')->label('Inviter')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('token')->label('Token')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('sent_at')->dateTime()->label('Sent At')->sortable(),
                Tables\Columns\TextColumn::make('accepted_at')->dateTime()->label('Accepted At')->sortable(),
//                Tables\Columns\TextColumn::make('acceptedUser.name')->label('Accepted By')->toggleable(),
                Tables\Columns\TextColumn::make('expires_at')->dateTime()->label('Expires At')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->since()->label('Created'),
            ])
            ->filters([
            ])
            ->actions([
            ])
            ->bulkActions([
            ]);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvitations::route('/'),
        ];
    }
}
