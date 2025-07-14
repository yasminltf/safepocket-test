<?php

namespace App\Filament\Resources\SupportTicketResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\SupportMessage;
use Filament\Support\Enums\FontWeight;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    protected static ?string $title = 'Messages & Replies';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(fn() => filament()->auth()->user()->id),
                
                Forms\Components\Textarea::make('content')
                    ->label('Your Reply')
                    ->placeholder('Type your reply here...')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->rows(4),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('content')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('From')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->badge()
                    ->color(fn($record) => $record->user_id === filament()->auth()->user()->id ? 'success' : 'info'),
                
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('content')
                    ->label('Message')
                    ->limit(100)
                    ->searchable()
                    ->wrap(),
                
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Read')
                    ->boolean()
                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Sent At')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Read Status')
                    ->placeholder('All Messages')
                    ->trueLabel('Read Messages')
                    ->falseLabel('Unread Messages'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Reply to Ticket')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->button()
                    ->size('sm')
                    ->mutateFormDataUsing(function (array $data): array {
                        // Set the current user as the sender for admin replies
                        $data['user_id'] = filament()->auth()->user()->id;
                        $data['is_read'] = false; // Mark as unread for the ticket owner
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'));
    }

    protected function afterCreate(): void
    {
        // Update ticket status when admin replies
        $ticket = $this->getOwnerRecord();
        if ($ticket && $ticket->status === 'pending') {
            $ticket->update(['status' => 'completed']);
        }
    }

    protected function afterSave(): void
    {
        // Alternative method to update ticket status
        $ticket = $this->getOwnerRecord();
        if ($ticket && $ticket->status === 'pending') {
            $ticket->update(['status' => 'completed']);
        }
    }

    public function createRecord(array $data): Model
    {
        $record = parent::createRecord($data);
        
        // Update ticket status when admin replies
        $ticket = $this->getOwnerRecord();
        if ($ticket && $ticket->status === 'pending') {
            $ticket->update(['status' => 'completed']);
        }
        
        return $record;
    }
} 