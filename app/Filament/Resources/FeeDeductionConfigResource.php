<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeeDeductionConfigResource\Pages;
use App\Models\FeeDeductionConfig;
use App\Services\ConfigNotificationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class FeeDeductionConfigResource extends Resource
{
    protected static ?string $model = FeeDeductionConfig::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'System Configuration';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Fee Deduction Configuration')
                    ->schema([
                        Select::make('fee_paid_by')
                            ->label('Who Pays Platform Fee')
                            ->options([
                                'buyer' => 'Buyer Only',
                                'seller' => 'Seller Only',
                                'both' => 'Both Buyer and Seller (50% each)',
                            ])
                            ->default('buyer')
                            ->required()
                            ->helperText('Select who will pay the platform fee for transactions'),
                    ])
                    ->columns(1),

                Section::make('Effective Date')
                    ->schema([
                        Forms\Components\DateTimePicker::make('effective_from')
                            ->label('Effective From')
                            ->helperText('When this configuration becomes active. Leave empty to apply immediately to all transactions.')
                            ->timezone('UTC')
                            ->displayFormat('Y-m-d H:i')
                            ->native(false),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fee_paid_by')
                    ->label('Fee Paid By')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'buyer' => 'Buyer Only',
                        'seller' => 'Seller Only',
                        'both' => 'Both Buyer and Seller (50% each)',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'buyer' => 'success',
                        'seller' => 'warning',
                        'both' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('effective_from')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? $state->format('Y-m-d H:i') : 'Immediate'),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Last Updated'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('send_notification')
                    ->label('Send Notification')
                    ->icon('heroicon-o-bell')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Send Fee Structure Change Notification')
                    ->modalDescription('This will send email and in-app notifications to all verified users about this fee structure change.')
                    ->modalSubmitActionLabel('Send Notifications')
                    ->action(function (FeeDeductionConfig $record) {
                        $notificationService = new ConfigNotificationService();
                        $result = $notificationService->notifyUsersAboutFeeDeductionChange($record);

                        if ($result['success']) {
                            $errorMessage = '';
                            if (!empty($result['errors'])) {
                                $errorMessage = ' Some errors occurred: ' . implode(', ', array_slice($result['errors'], 0, 3));
                                if (count($result['errors']) > 3) {
                                    $errorMessage .= ' and ' . (count($result['errors']) - 3) . ' more...';
                                }
                            }

                            Notification::make()
                                ->title('Notifications Sent Successfully')
                                ->body("Sent to {$result['users_notified']} users ({$result['emails_sent']} emails).{$errorMessage}")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Failed to Send Notifications')
                                ->body('Error: ' . implode(', ', $result['errors']))
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFeeDeductionConfigs::route('/'),
            'edit' => Pages\EditFeeDeductionConfig::route('/{record}/edit'),
        ];
    }
}
