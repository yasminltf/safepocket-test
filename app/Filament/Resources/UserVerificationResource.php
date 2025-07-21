<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserVerificationResource\Pages;
use App\Models\UserVerification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;

class UserVerificationResource extends Resource
{
    protected static ?string $model = UserVerification::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'User Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable(),
                
                TextInput::make('phone_number')
                    ->tel()
                    ->maxLength(20),
                
                Toggle::make('phone_verified')
                    ->default(false),
                
                Forms\Components\Textarea::make('address')
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                Toggle::make('address_verified')
                    ->default(false),
                
                Select::make('id_type')
                    ->options([
                        'passport' => 'Passport',
                        'drivers_license' => 'Driver\'s License',
                        'national_id' => 'National ID Card',
                    ]),
                
                FileUpload::make('id_front_path')
                    ->image()
                    ->directory('id-documents')
                    ->visibility('private')
                    ->maxSize(5120),
                
                FileUpload::make('id_back_path')
                    ->image()
                    ->directory('id-documents')
                    ->visibility('private')
                    ->maxSize(5120),
                
                FileUpload::make('selfie_path')
                    ->image()
                    ->directory('selfies')
                    ->visibility('private')
                    ->maxSize(5120),
                
                Toggle::make('biometric_verified')
                    ->default(false),
                
                Select::make('verification_status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending'),
                
                Textarea::make('admin_comment')
                    ->maxLength(1000)
                    ->rows(3)
                    ->helperText('Admin comment for verification status'),
                
                Select::make('stage')
                    ->options([
                        1 => 'Stage 1',
                        2 => 'Stage 2',
                    ])
                    ->default(1)
                    ->required(),
                
                TextInput::make('max_transactions')
                    ->numeric()
                    ->default(3)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('user.user_level')
                    ->label('Current Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'starter' => 'gray',
                        'intermediate' => 'warning',
                        'advanced' => 'info',
                        'trusted_merchant' => 'success',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('phone_number')
                    ->searchable()
                    ->toggleable(),
                
                ToggleColumn::make('phone_verified')
                    ->label('Phone'),
                ToggleColumn::make('address_verified')
                    ->label('Address'),
                ToggleColumn::make('biometric_verified')
                    ->label('Biometric'),
                
                TextColumn::make('verification_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                
                TextColumn::make('id_type')
                    ->label('ID Type')
                    ->formatStateUsing(fn ($state) => ucfirst(str_replace('_', ' ', $state)))
                    ->toggleable(),
                
                TextColumn::make('stage')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '1' => 'warning',
                        '2' => 'success',
                        default => 'gray',
                    }),
                
                TextColumn::make('max_transactions'),
                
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
                Tables\Filters\SelectFilter::make('stage')
                    ->options([
                        1 => 'Stage 1',
                        2 => 'Stage 2',
                    ]),
                Tables\Filters\TernaryFilter::make('phone_verified'),
                Tables\Filters\TernaryFilter::make('address_verified'),
                Tables\Filters\TernaryFilter::make('biometric_verified'),
                Tables\Filters\SelectFilter::make('verification_status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve_verification')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (UserVerification $record) {
                        $record->update([
                            'verification_status' => 'approved',
                            'admin_comment' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
                        ]);
                        
                        // Update user level based on verification status
                        $record->updateUserLevel();
                        
                        return redirect()->back()->with('success', 'Verification approved successfully');
                    })
                    ->visible(fn (UserVerification $record) => $record->verification_status !== 'approved'),
                Tables\Actions\Action::make('reject_verification')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (UserVerification $record) {
                        $record->update([
                            'verification_status' => 'rejected',
                            'admin_comment' => 'Rejected by admin on ' . now()->format('Y-m-d H:i:s')
                        ]);
                        
                        // Update user level based on verification status
                        $record->updateUserLevel();
                        
                        return redirect()->back()->with('success', 'Verification rejected');
                    })
                    ->visible(fn (UserVerification $record) => $record->verification_status !== 'rejected'),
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
            'index' => Pages\ListUserVerifications::route('/'),
            'create' => Pages\CreateUserVerification::route('/create'),
            'edit' => Pages\EditUserVerification::route('/{record}/edit'),
            'view' => Pages\ViewUserVerification::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('biometric_verified', false)->count();
    }
} 