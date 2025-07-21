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
                    ->maxLength(20)
                    ->disabled(),
                
                Toggle::make('phone_verified')
                    ->default(false)
                    ->disabled(),
                
                Forms\Components\Textarea::make('address')
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->disabled(),
                
                Toggle::make('address_verified')
                    ->default(false)
                    ->disabled(),
                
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
                
                Toggle::make('biometric_verified')
                    ->default(false)
                    ->disabled(),
                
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
                    ->required()
                    ->disabled(),
                
                TextInput::make('max_transactions')
                    ->numeric()
                    ->default(3)
                    ->required()
                    ->disabled(),
                
                // Custom file viewer section
                Forms\Components\Section::make('Verification Files')
                    ->description('View uploaded verification documents and media')
                    ->schema([
                        Forms\Components\Placeholder::make('verification_summary')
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
                                
                                return "<div class='space-y-2'>
                                    <div class='text-sm font-medium text-gray-900'>{$status}</div>
                                    <div class='text-sm text-gray-600'>Files: " . implode(', ', $files) . "</div>
                                </div>";
                            }),
                                                Forms\Components\Placeholder::make('id_front_link')
                            ->label('ID Front Document')
                            ->content(function ($record) {
                                if ($record && $record->id_front_path) {
                                    $path = storage_path('app/private/' . $record->id_front_path);
                                    if (file_exists($path)) {
                                        $size = filesize($path);
                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                        return "<div class='space-y-2'>
                                            <div class='text-sm text-gray-600'>File: {$record->id_front_path}</div>
                                            <div class='text-sm text-gray-600'>Size: {$sizeFormatted}</div>
                                            <div class='text-sm text-gray-600'>Type: Image</div>
                                            <div class='text-sm text-gray-600'>Status: ✅ File exists on server</div>
                                        </div>";
                                    }
                                }
                                return 'No file uploaded';
                            }),
                        
                                                Forms\Components\Placeholder::make('id_back_link')
                            ->label('ID Back Document')
                            ->content(function ($record) {
                                if ($record && $record->id_back_path) {
                                    $path = storage_path('app/private/' . $record->id_back_path);
                                    if (file_exists($path)) {
                                        $size = filesize($path);
                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                        return "<div class='space-y-2'>
                                            <div class='text-sm text-gray-600'>File: {$record->id_back_path}</div>
                                            <div class='text-sm text-gray-600'>Size: {$sizeFormatted}</div>
                                            <div class='text-sm text-gray-600'>Type: Image</div>
                                            <div class='text-sm text-gray-600'>Status: ✅ File exists on server</div>
                                        </div>";
                                    }
                                }
                                return 'No file uploaded';
                            }),
                        
                                                Forms\Components\Placeholder::make('selfie_link')
                            ->label('Selfie Image')
                            ->content(function ($record) {
                                if ($record && $record->selfie_path) {
                                    $path = storage_path('app/private/' . $record->selfie_path);
                                    if (file_exists($path)) {
                                        $size = filesize($path);
                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                        return "<div class='space-y-2'>
                                            <div class='text-sm text-gray-600'>File: {$record->selfie_path}</div>
                                            <div class='text-sm text-gray-600'>Size: {$sizeFormatted}</div>
                                            <div class='text-sm text-gray-600'>Type: Image</div>
                                            <div class='text-sm text-gray-600'>Status: ✅ File exists on server</div>
                                        </div>";
                                    }
                                }
                                return 'No file uploaded';
                            }),
                        
                                                Forms\Components\Placeholder::make('selfie_video_link')
                            ->label('Selfie Video')
                            ->content(function ($record) {
                                if ($record && $record->selfie_video_path) {
                                    $path = storage_path('app/private/' . $record->selfie_video_path);
                                    if (file_exists($path)) {
                                        $size = filesize($path);
                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                        return "<div class='space-y-2'>
                                            <div class='text-sm text-gray-600'>File: {$record->selfie_video_path}</div>
                                            <div class='text-sm text-gray-600'>Size: {$sizeFormatted}</div>
                                            <div class='text-sm text-gray-600'>Type: Video</div>
                                            <div class='text-sm text-gray-600'>Status: ✅ File exists on server</div>
                                        </div>";
                                    }
                                }
                                return 'No file uploaded';
                            }),
                    ]),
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
            'view' => Pages\ViewUserVerification::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('biometric_verified', false)->count();
    }
} 