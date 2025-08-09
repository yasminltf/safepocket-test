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
use App\Models\Notification;
use App\Mail\SupportTicketReplyMail;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Mail;
use Filament\Notifications\Notification as FilamentNotification;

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
                    ->modalHeading('Reply to Support Ticket')
                    ->modalDescription('Your reply will be sent to the user via email and in-app notification.')
                    ->modalSubmitActionLabel('Send Reply')
                    ->mutateFormDataUsing(function (array $data): array {
                        // Set the current user as the sender for admin replies
                        $data['user_id'] = filament()->auth()->user()->id;
                        $data['is_read'] = false; // Mark as unread for the ticket owner
                        return $data;
                    })
                    ->after(function ($record) {
                        // This runs after the record is created
                        \Log::info('CreateAction after callback triggered', ['record_id' => $record->id]);
                        
                        $ticket = $this->getOwnerRecord();
                        
                        // Update ticket status when admin replies
                        if ($ticket && $ticket->status === 'pending') {
                            $ticket->update(['status' => 'completed']);
                        }
                        
                        // Send notification and email to the ticket owner
                        $this->sendNotificationAndEmail($ticket, $record);
                        
                        FilamentNotification::make()
                            ->success()
                            ->title('Reply sent!')
                            ->body('The user has been notified via email and in-app notification.')
                            ->send();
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



    /**
     * Send notification and email to the ticket owner
     */
    protected function sendNotificationAndEmail($ticket, $message): void
    {
        \Log::info('sendNotificationAndEmail called', [
            'ticket_id' => $ticket->id,
            'message_id' => $message->id,
            'user_id' => $ticket->user_id,
        ]);

        try {
            // Send in-app notification
            $notification = Notification::create([
                'user_id' => $ticket->user_id,
                'title' => 'Support Ticket Reply',
                'message' => "You have received a new reply to your support ticket: {$ticket->title}",
                'type' => 'support',
                'icon' => 'info-circle',
                'metadata' => [
                    'ticket_id' => $ticket->id,
                    'message_id' => $message->id,
                    'admin_name' => filament()->auth()->user()->name,
                ],
                'read_at' => null,
            ]);

            \Log::info('Notification created', ['notification_id' => $notification->id]);

            // Send email notification
            if ($ticket->user && $ticket->user->email) {
                // Load the user relationship for the message to avoid errors in email template
                $message->load('user');
                Mail::to($ticket->user->email)->send(new SupportTicketReplyMail($ticket, $message));
                \Log::info('Email sent successfully');
            } else {
                \Log::warning('No user or email found for ticket');
            }

        } catch (\Exception $e) {
            // Log error but don't fail the operation
            \Log::error('Failed to send support ticket reply notification: ' . $e->getMessage());
            
            FilamentNotification::make()
                ->title('Reply Sent')
                ->body('Reply sent successfully, but there was an issue with notifications. Please check logs.')
                ->warning()
                ->send();
        }
    }
} 