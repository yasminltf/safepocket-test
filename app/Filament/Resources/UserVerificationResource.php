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
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Actions;
use App\Traits\NotificationService;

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
                    ->maxLength(20)
                    ->disabled(),
                
                Toggle::make('phone_verified')
                    ->default(false)
                    ->disabled(),
                
                // Forms\Components\Textarea::make('address')
                //     ->maxLength(255)
                //     ->columnSpanFull()
                //     ->disabled(),
                
                // Toggle::make('address_verified')
                //     ->default(false)
                //     ->disabled(),
                
                Select::make('id_type')
                    ->options([
                        'passport' => 'Passport',
                        'drivers_license' => 'Driver\'s License',
                        'national_id' => 'National ID Card',
                    ])
                    ->disabled(),
                
                TextInput::make('id_front_path')
                    ->label('ID Front Document')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Click the link below to view the document'),
                
                TextInput::make('id_back_path')
                    ->label('ID Back Document')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Click the link below to view the document'),
                
                TextInput::make('selfie_path')
                    ->label('Selfie Image')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Click the link below to view the image'),
                
                TextInput::make('selfie_video_path')
                    ->label('Selfie Video')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Click the link below to view the video'),
                
                // Toggle::make('biometric_verified')
                //     ->default(false)
                //     ->disabled(),
                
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
                
                // Select::make('stage')
                //     ->options([
                //         1 => 'Stage 1',
                //         2 => 'Stage 2',
                //     ])
                //     ->default(1)
                //     ->required()
                //     ->disabled(),
                
                TextInput::make('max_transactions')
                    ->numeric()
                    ->default(3)
                    ->required()
                    ->disabled(),
                
                // Custom file viewer section
                Section::make('Verification Files')
                    ->description('View uploaded verification documents and media')
                    ->schema([
                        Placeholder::make('verification_summary')
                            ->label('Verification Summary')
                            ->content(function ($record) {
                                if (!$record) return 'No verification record';
                                
                                $files = [];
                                if ($record->id_front_path && file_exists(storage_path('app/private/' . $record->id_front_path))) $files[] = 'ID Front';
                                if ($record->id_back_path && file_exists(storage_path('app/private/' . $record->id_back_path))) $files[] = 'ID Back';
                                if ($record->selfie_path && file_exists(storage_path('app/private/' . $record->selfie_path))) $files[] = 'Selfie';
                                if ($record->selfie_video_path && file_exists(storage_path('app/private/' . $record->selfie_video_path))) $files[] = 'Selfie Video';
                                
                                $count = count($files);
                                $status = $count > 0 ? "✅ {$count} file(s) uploaded" : "❌ No files uploaded";
                                
                                return "{$status}\nFiles: " . implode(', ', $files);
                            }),
                        
                        Grid::make(2)
                            ->schema([
                                // ID Front Document
                                Section::make('ID Front Document')
                                    ->schema([
                                        Placeholder::make('id_front_info')
                                            ->content(function ($record) {
                                                if ($record && $record->id_front_path) {
                                                    $path = storage_path('app/private/' . $record->id_front_path);
                                                    if (file_exists($path)) {
                                                        $size = filesize($path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "File: {$record->id_front_path}\nSize: {$sizeFormatted}\nType: Image\nStatus: ✅ File exists on server";
                                                    }
                                                }
                                                return 'No file uploaded';
                                            }),
                                        Actions::make([
                                            Action::make('view_id_front')
                                                ->label('View Document')
                                                ->icon('heroicon-o-eye')
                                                ->color('primary')
                                                ->url(function ($record) {
                                                    if ($record && $record->id_front_path) {
                                                        return route('admin.files', ['filename' => $record->id_front_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->id_front_path && file_exists(storage_path('app/private/' . $record->id_front_path))),
                                        ]),
                                    ]),
                                
                                // ID Back Document
                                Section::make('ID Back Document')
                                    ->schema([
                                        Placeholder::make('id_back_info')
                                            ->content(function ($record) {
                                                if ($record && $record->id_back_path) {
                                                    $path = storage_path('app/private/' . $record->id_back_path);
                                                    if (file_exists($path)) {
                                                        $size = filesize($path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "File: {$record->id_back_path}\nSize: {$sizeFormatted}\nType: Image\nStatus: ✅ File exists on server";
                                                    }
                                                }
                                                return 'No file uploaded';
                                            }),
                                        Actions::make([
                                            Action::make('view_id_back')
                                                ->label('View Document')
                                                ->icon('heroicon-o-eye')
                                                ->color('primary')
                                                ->url(function ($record) {
                                                    if ($record && $record->id_back_path) {
                                                        return route('admin.files', ['filename' => $record->id_back_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->id_back_path && file_exists(storage_path('app/private/' . $record->id_back_path))),
                                        ]),
                                    ]),
                                
                                // Selfie Image
                                Section::make('Selfie Image')
                                    ->schema([
                                        Placeholder::make('selfie_info')
                                            ->content(function ($record) {
                                                if ($record && $record->selfie_path) {
                                                    $path = storage_path('app/private/' . $record->selfie_path);
                                                    if (file_exists($path)) {
                                                        $size = filesize($path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "File: {$record->selfie_path}\nSize: {$sizeFormatted}\nType: Image\nStatus: ✅ File exists on server";
                                                    }
                                                }
                                                return 'No file uploaded';
                                            }),
                                        Actions::make([
                                            Action::make('view_selfie')
                                                ->label('View Image')
                                                ->icon('heroicon-o-eye')
                                                ->color('primary')
                                                ->url(function ($record) {
                                                    if ($record && $record->selfie_path) {
                                                        return route('admin.files', ['filename' => $record->selfie_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->selfie_path && file_exists(storage_path('app/private/' . $record->selfie_path))),
                                        ]),
                                    ]),
                                
                                // Selfie Video
                                Section::make('Selfie Video')
                                    ->schema([
                                        Placeholder::make('selfie_video_info')
                                            ->content(function ($record) {
                                                if ($record && $record->selfie_video_path) {
                                                    $path = storage_path('app/private/' . $record->selfie_video_path);
                                                    if (file_exists($path)) {
                                                        $size = filesize($path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "File: {$record->selfie_video_path}\nSize: {$sizeFormatted}\nType: Video\nStatus: ✅ File exists on server";
                                                    }
                                                }
                                                return 'No file uploaded';
                                            }),
                                        Actions::make([
                                            Action::make('view_selfie_video')
                                                ->label('View Video')
                                                ->icon('heroicon-o-eye')
                                                ->color('primary')
                                                ->url(function ($record) {
                                                    if ($record && $record->selfie_video_path) {
                                                        return route('admin.files', ['filename' => $record->selfie_video_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->selfie_video_path && file_exists(storage_path('app/private/' . $record->selfie_video_path))),
                                        ]),
                                    ]),
                            ]),
                    ])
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
                
                // ToggleColumn::make('phone_verified')
                //     ->label('Phone'),
                // ToggleColumn::make('address_verified')
                //     ->label('Address'),
                // ToggleColumn::make('biometric_verified')
                //     ->label('Biometric'),
                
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
            // ->filters([
            //     Tables\Filters\SelectFilter::make('user_level')
            //         ->options([
            //             'starter' => 'Starter',
            //             'intermediate' => 'Intermediate',
            //             'advanced' => 'Advanced',
            //             'trusted_merchant' => 'Trusted Merchant',
            //         ]),
            //     Tables\Filters\TernaryFilter::make('phone_verified'),
            //     // Tables\Filters\TernaryFilter::make('address_verified'),
            //     // Tables\Filters\TernaryFilter::make('biometric_verified'),
            //     Tables\Filters\SelectFilter::make('verification_status')
            //         ->options([
            //             'pending' => 'Pending',
            //             'approved' => 'Approved',
            //             'rejected' => 'Rejected',
            //         ]),
            // ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('approve_verification')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Verification')
                    ->modalDescription('Are you sure you want to approve this verification? This will upgrade the user\'s level and send them a notification.')
                    ->modalSubmitActionLabel('Yes, Approve')
                    ->action(function (UserVerification $record) {
                        $record->update([
                            'verification_status' => 'approved',
                            'admin_comment' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
                        ]);
                        
                        // Update user level based on verification status
                        $record->updateUserLevel();
                        
                        // Send notification to user
                        $record->sendVerificationApprovedNotification();
                        
                        return redirect()->back()->with('success', 'Verification approved successfully. User has been notified.');
                    })
                    ->visible(fn (UserVerification $record) => $record->verification_status !== 'approved'),
                Tables\Actions\Action::make('reject_verification')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason (Optional)')
                            ->placeholder('Please provide a reason for rejection...')
                            ->rows(3)
                            ->maxLength(500)
                    ])
                    ->action(function (UserVerification $record, array $data) {
                        $rejectionReason = $data['rejection_reason'] ?? 'Rejected by admin on ' . now()->format('Y-m-d H:i:s');
                        
                        $record->update([
                            'verification_status' => 'rejected',
                            'admin_comment' => $rejectionReason
                        ]);
                        
                        // Update user level based on verification status
                        $record->updateUserLevel();
                        
                        // Send notification to user
                        $record->sendVerificationRejectedNotification($rejectionReason);
                        
                        return redirect()->back()->with('success', 'Verification rejected. User has been notified.');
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
            'view' => Pages\ViewUserVerification::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('biometric_verified', false)->count();
    }
} 