<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommissionConfigResource\Pages;
use App\Models\CommissionConfig;
use App\Services\ConfigNotificationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class CommissionConfigResource extends Resource
{
    protected static ?string $model = CommissionConfig::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationGroup = 'System Configuration';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(100)
                            ->helperText('Display name for this commission tier'),
                        
                        Textarea::make('description')
                            ->maxLength(500)
                            ->rows(3)
                            ->helperText('Description of this commission tier'),
                        
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Order in which tiers are displayed'),
                        
                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Whether this commission tier is active'),
                    ])
                    ->columns(2),

                Section::make('Amount Range')
                    ->schema([
                        TextInput::make('min_amount')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->required()
                            ->helperText('Minimum transaction amount for this tier'),
                        
                        TextInput::make('max_amount')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->helperText('Maximum transaction amount for this tier (leave empty for unlimited)'),
                    ])
                    ->columns(2),

                Section::make('Fee Configuration')
                    ->schema([
                        TextInput::make('platform_fee_rate')
                            ->numeric()
                            ->step(0.0001)
                            ->suffix('%')
                            ->required()
                            ->helperText('Platform fee rate as percentage (e.g., 0.01 for 1%)'),
                        
                        TextInput::make('minimum_fee')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->default(0.00)
                            ->helperText('Minimum platform fee amount in EUR'),
                    ])
                    ->columns(2),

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
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('min_amount')
                    ->money('EUR')
                    ->sortable(),
                
                TextColumn::make('max_amount')
                    ->money('EUR')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? '€' . number_format($state, 2) : 'Unlimited'),
                
                TextColumn::make('platform_fee_rate')
                    ->formatStateUsing(fn ($state) => number_format($state * 100, 2) . '%')
                    ->sortable(),
                
                TextColumn::make('minimum_fee')
                    ->money('EUR')
                    ->sortable(),
                
                TextColumn::make('effective_from')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? $state->format('Y-m-d H:i') : 'Immediate'),
                
                ToggleColumn::make('is_active')
                    ->label('Active'),
                
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Action::make('send_notification')
                    ->label('Send Notification')
                    ->icon('heroicon-o-bell')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Send Commission Change Notification')
                    ->modalDescription('This will send email and in-app notifications to all verified users about this commission configuration change.')
                    ->modalSubmitActionLabel('Send Notifications')
                    ->action(function (CommissionConfig $record) {
                        $notificationService = new ConfigNotificationService();
                        $result = $notificationService->notifyUsersAboutCommissionChange($record);
                        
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
                    })
                    ->visible(fn (CommissionConfig $record) => $record->is_active),
            ])
            ->bulkActions([])
            ->defaultSort('sort_order')
            ->defaultSort('min_amount');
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCommissionConfigs::route('/'),
            'edit' => Pages\EditCommissionConfig::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }
}
