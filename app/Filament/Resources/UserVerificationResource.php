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
use Illuminate\Support\Facades\Storage;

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
                                if ($record->id_front_path && Storage::disk('hetzner')->exists($record->id_front_path)) $files[] = 'ID Front';
                                if ($record->id_back_path && Storage::disk('hetzner')->exists($record->id_back_path)) $files[] = 'ID Back';
                                if ($record->selfie_path && Storage::disk('hetzner')->exists($record->selfie_path)) $files[] = 'Selfie';
                                if ($record->selfie_video_path && Storage::disk('hetzner')->exists($record->selfie_video_path)) $files[] = 'Selfie Video';

                                $count = count($files);
                                $status = $count > 0 ? "✅ {$count} file(s) uploaded" : "❌ No files uploaded";

                                return $status;
                            }),
                        
                        Placeholder::make('verification_files')
                            ->label('Files Uploaded')
                            ->content(function ($record) {
                                if (!$record) return 'No verification record';

                                $files = [];
                                if ($record->id_front_path && Storage::disk('hetzner')->exists($record->id_front_path)) $files[] = 'ID Front';
                                if ($record->id_back_path && Storage::disk('hetzner')->exists($record->id_back_path)) $files[] = 'ID Back';
                                if ($record->selfie_path && Storage::disk('hetzner')->exists($record->selfie_path)) $files[] = 'Selfie';
                                if ($record->selfie_video_path && Storage::disk('hetzner')->exists($record->selfie_video_path)) $files[] = 'Selfie Video';

                                return empty($files) ? 'No files uploaded' : implode(', ', $files);
                            }),

                        Grid::make(2)
                            ->schema([
                                // ID Front Document
                                Section::make('ID Front Document')
                                    ->schema([
                                        Placeholder::make('id_front_info')
                                            ->content(function ($record) {
                                                if ($record && $record->id_front_path) {
                                                    if (Storage::disk('hetzner')->exists($record->id_front_path)) {
                                                        $size = Storage::disk('hetzner')->size($record->id_front_path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "Status: ✅ File uploaded\nSize: {$sizeFormatted}";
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
                                                        return route('admin.verification-files', ['filename' => $record->id_front_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->id_front_path && Storage::disk('hetzner')->exists($record->id_front_path)),
                                        ]),
                                    ]),

                                // ID Back Document
                                Section::make('ID Back Document')
                                    ->schema([
                                        Placeholder::make('id_back_info')
                                            ->content(function ($record) {
                                                if ($record && $record->id_back_path) {
                                                    if (Storage::disk('hetzner')->exists($record->id_back_path)) {
                                                        $size = Storage::disk('hetzner')->size($record->id_back_path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "Status: ✅ File uploaded\nSize: {$sizeFormatted}";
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
                                                        return route('admin.verification-files', ['filename' => $record->id_back_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->id_back_path && Storage::disk('hetzner')->exists($record->id_back_path)),
                                        ]),
                                    ]),

                                // Selfie Image
                                Section::make('Selfie Image')
                                    ->schema([
                                        Placeholder::make('selfie_info')
                                            ->content(function ($record) {
                                                if ($record && $record->selfie_path) {
                                                    if (Storage::disk('hetzner')->exists($record->selfie_path)) {
                                                        $size = Storage::disk('hetzner')->size($record->selfie_path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "Status: ✅ File uploaded\nSize: {$sizeFormatted}";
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
                                                        return route('admin.verification-files', ['filename' => $record->selfie_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->selfie_path && Storage::disk('hetzner')->exists($record->selfie_path)),
                                        ]),
                                    ]),

                                // Selfie Video
                                Section::make('Selfie Video')
                                    ->schema([
                                        Placeholder::make('selfie_video_info')
                                            ->content(function ($record) {
                                                if ($record && $record->selfie_video_path) {
                                                    if (Storage::disk('hetzner')->exists($record->selfie_video_path)) {
                                                        $size = Storage::disk('hetzner')->size($record->selfie_video_path);
                                                        $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                        return "Status: ✅ File uploaded\nSize: {$sizeFormatted}";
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
                                                        return route('admin.verification-files', ['filename' => $record->selfie_video_path]);
                                                    }
                                                    return '#';
                                                })
                                                ->openUrlInNewTab()
                                                ->visible(fn ($record) => $record && $record->selfie_video_path && Storage::disk('hetzner')->exists($record->selfie_video_path)),
                                        ]),
                                    ]),
                            ]),

                        // Verification Actions Section
                        Section::make('Verification Actions')
                            ->description('Approve, reject, or manage verification status')
                            ->schema([
                                Actions::make([
                                    Action::make('approve_verification')
                                        ->label('Approve Verification')
                                        ->icon('heroicon-o-check-circle')
                                        ->color('success')
                                        ->requiresConfirmation()
                                        ->modalHeading('Approve Verification')
                                        ->modalDescription('Are you sure you want to approve this verification? This will upgrade the user\'s level and send them a notification.')
                                        ->modalSubmitActionLabel('Yes, Approve')
                                        ->visible(fn ($record) => $record->verification_status !== 'approved')
                                        ->action(function ($record) {
                                            $record->update([
                                                'verification_status' => 'approved',
                                                'admin_comment' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
                                            ]);

                                            // Update user level based on verification status
                                            $record->updateUserLevel();

                                            // Send notification to user
                                            $record->sendVerificationApprovedNotification();

                                            \Filament\Notifications\Notification::make()
                                                ->title('Verification approved successfully. User has been notified.')
                                                ->success()
                                                ->send();
                                        }),

                                    Action::make('reject_verification')
                                        ->label('Reject Verification')
                                        ->icon('heroicon-o-x-circle')
                                        ->color('danger')
                                        ->form([
                                            Textarea::make('rejection_reason')
                                                ->label('Rejection Reason (Optional)')
                                                ->placeholder('Please provide a reason for rejection...')
                                                ->rows(3)
                                                ->maxLength(500)
                                        ])
                                        ->visible(fn ($record) => $record->verification_status !== 'rejected')
                                        ->action(function ($record, array $data) {
                                            $rejectionReason = $data['rejection_reason'] ?? 'Rejected by admin on ' . now()->format('Y-m-d H:i:s');

                                            $record->update([
                                                'verification_status' => 'rejected',
                                                'admin_comment' => $rejectionReason
                                            ]);

                                            // Update user level based on verification status
                                            $record->updateUserLevel();

                                            // Send notification to user
                                            $record->sendVerificationRejectedNotification($rejectionReason);

                                            \Filament\Notifications\Notification::make()
                                                ->title('Verification rejected. User has been notified.')
                                                ->success()
                                                ->send();
                                        }),

                                    Action::make('sync_user_level')
                                        ->label('Sync User Level')
                                        ->icon('heroicon-o-arrow-path')
                                        ->color('warning')
                                        ->requiresConfirmation()
                                        ->modalHeading('Sync User Level')
                                        ->modalDescription(function ($record) {
                                            if (!$record || !$record->user) return 'No user record';
                                            
                                            $currentLevel = $record->user->user_level;
                                            $calculatedLevel = $record->user_level;
                                            
                                            return "This will update the user's level from '{$currentLevel}' to '{$calculatedLevel}' based on their verification status.";
                                        })
                                        ->modalSubmitActionLabel('Yes, Sync Level')
                                        ->visible(function ($record) {
                                            if (!$record || !$record->user) return false;
                                            return $record->user->user_level !== $record->user_level;
                                        })
                                        ->action(function ($record) {
                                            if ($record->user) {
                                                $oldLevel = $record->user->user_level;
                                                $record->updateUserLevel();
                                                $newLevel = $record->user->fresh()->user_level;
                                                
                                                \Filament\Notifications\Notification::make()
                                                    ->title("User level updated from '{$oldLevel}' to '{$newLevel}' successfully")
                                                    ->success()
                                                    ->send();
                                            }
                                        }),
                                    ]),
                            ]),
                    ]),

                // Address Verification Section
                Section::make('Address Verification')
                    ->description('View and manage user address verification')
                    ->schema([
                        Placeholder::make('address_summary')
                            ->label('Address Status')
                            ->content(function ($record) {
                                if (!$record || !$record->user) return 'No user record';
                                
                                $verificationAddress = $record->user->verificationAddress;
                                if (!$verificationAddress) {
                                    return "❌ No address verification submitted";
                                }
                                
                                $status = match($verificationAddress->status) {
                                    'pending' => '⏳ Pending Review',
                                    'approved' => '✅ Approved',
                                    'rejected' => '❌ Rejected',
                                    default => '❓ Unknown Status'
                                };
                                
                                return $status;
                            }),
                        
                        Placeholder::make('address_full')
                            ->label('Full Address')
                            ->content(function ($record) {
                                if (!$record || !$record->user || !$record->user->verificationAddress) {
                                    return 'No address verification submitted';
                                }
                                
                                return $record->user->verificationAddress->full_address;
                            }),
                        
                        Placeholder::make('address_images_count')
                            ->label('Images Uploaded')
                            ->content(function ($record) {
                                if (!$record || !$record->user || !$record->user->verificationAddress) {
                                    return 'No address verification submitted';
                                }
                                
                                $verificationAddress = $record->user->verificationAddress;
                                $imageCount = $verificationAddress->image_paths ? count($verificationAddress->image_paths) : 0;
                                
                                return "{$imageCount} image(s) uploaded";
                            }),
                        
                        Placeholder::make('address_submitted')
                            ->label('Submitted Date')
                            ->content(function ($record) {
                                if (!$record || !$record->user || !$record->user->verificationAddress) {
                                    return 'No address verification submitted';
                                }
                                
                                return $record->user->verificationAddress->created_at->format('Y-m-d H:i');
                            }),
                        
                        // Address Details
                        Section::make('Address Details')
                            ->schema([
                                Placeholder::make('address_details')
                                    ->content(function ($record) {
                                        if (!$record || !$record->user || !$record->user->verificationAddress) {
                                            return 'No address verification submitted';
                                        }
                                        
                                        $addr = $record->user->verificationAddress;
                                        return "Street: {$addr->street_line}\nCity: {$addr->city}\nState: {$addr->state}\nZIP: {$addr->zip}\nCountry: {$addr->country->name}\nStatus: {$addr->status}";
                                    }),
                                
                                // Address Verification Actions
                                Actions::make([
                                    Action::make('approve_address')
                                        ->label('Approve Address')
                                        ->icon('heroicon-o-check-circle')
                                        ->color('success')
                                        ->requiresConfirmation()
                                        ->action(function ($record) {
                                            if ($record->user && $record->user->verificationAddress) {
                                                $record->user->verificationAddress->update([
                                                    'status' => 'approved',
                                                    'verified_at' => now(),
                                                    'verified_by' => \Illuminate\Support\Facades\Auth::id(),
                                                    'admin_comment' => 'Address approved by admin on ' . now()->format('Y-m-d H:i:s')
                                                ]);
                                                
                                                // Update user level
                                                $oldLevel = $record->user->user_level;
                                                $record->updateUserLevel();
                                                $newLevel = $record->user->fresh()->user_level;
                                                
                                                // Send notification to user
                                                $record->createCustomNotification($record->user, [
                                                    'type' => 'address_verification_approved',
                                                    'title' => 'Address Verification Approved',
                                                    'message' => 'Your address verification has been approved! This may unlock new features and increase your transaction limits.',
                                                    'icon' => 'tick-circle',
                                                    'action_buttons' => [
                                                        [
                                                            'text' => 'View Profile',
                                                            'action' => 'navigate',
                                                            'route' => 'profile.level',
                                                            'style' => 'primary'
                                                        ]
                                                    ],
                                                    'metadata' => [
                                                        'verification_type' => 'address',
                                                        'old_level' => $oldLevel,
                                                        'new_level' => $newLevel,
                                                        'approved_at' => now()->toISOString(),
                                                        'admin_id' => \Illuminate\Support\Facades\Auth::id()
                                                    ]
                                                ]);
                                                
                                                \Filament\Notifications\Notification::make()
                                                    ->title('Address verification approved successfully')
                                                    ->success()
                                                    ->send();
                                            }
                                        })
                                        ->visible(fn ($record) => $record->user && $record->user->verificationAddress && $record->user->verificationAddress->status !== 'approved'),
                                    
                                    Action::make('reject_address')
                                        ->label('Reject Address')
                                        ->icon('heroicon-o-x-circle')
                                        ->color('danger')
                                        ->form([
                                            Textarea::make('rejection_reason')
                                                ->label('Rejection Reason')
                                                ->placeholder('Please provide a reason for rejection...')
                                                ->required()
                                                ->rows(3)
                                                ->maxLength(500)
                                        ])
                                        ->action(function ($record, array $data) {
                                            if ($record->user && $record->user->verificationAddress) {
                                                $record->user->verificationAddress->update([
                                                    'status' => 'rejected',
                                                    'admin_comment' => $data['rejection_reason'],
                                                    'verified_by' => \Illuminate\Support\Facades\Auth::id(),
                                                ]);
                                                
                                                // Update user level
                                                $record->updateUserLevel();
                                                
                                                // Send notification to user
                                                $record->createCustomNotification($record->user, [
                                                    'type' => 'address_verification_rejected',
                                                    'title' => 'Address Verification Rejected',
                                                    'message' => 'Your address verification has been rejected. Reason: ' . $data['rejection_reason'] . '. You can submit a new verification from your profile.',
                                                    'icon' => 'close-circle',
                                                    'action_buttons' => [
                                                        [
                                                            'text' => 'Submit New Verification',
                                                            'action' => 'navigate',
                                                            'route' => 'profile.level',
                                                            'style' => 'primary'
                                                        ]
                                                    ],
                                                    'metadata' => [
                                                        'verification_type' => 'address',
                                                        'rejection_reason' => $data['rejection_reason'],
                                                        'rejected_at' => now()->toISOString(),
                                                        'admin_id' => \Illuminate\Support\Facades\Auth::id()
                                                    ]
                                                ]);
                                                
                                                \Filament\Notifications\Notification::make()
                                                    ->title('Address verification rejected successfully')
                                                    ->success()
                                                    ->send();
                                            }
                                        })
                                        ->visible(fn ($record) => $record->user && $record->user->verificationAddress && $record->user->verificationAddress->status !== 'rejected'),
                                ])
                                ->visible(fn ($record) => $record->user && $record->user->verificationAddress),
                            ])
                            ->visible(fn ($record) => $record->user && $record->user->verificationAddress),
                        
                        // Address Images Section
                        Section::make('Address Verification Images')
                            ->schema([
                                Placeholder::make('address_images')
                                    ->content(function ($record) {
                                        if (!$record || !$record->user || !$record->user->verificationAddress) {
                                            return 'No address verification submitted';
                                        }
                                        
                                        $verificationAddress = $record->user->verificationAddress;
                                        if (!$verificationAddress->image_paths || empty($verificationAddress->image_paths)) {
                                            return 'No images uploaded';
                                        }
                                        
                                        $totalImages = count($verificationAddress->image_paths);
                                        return "Total Images: {$totalImages}";
                                    }),
                                
                                Placeholder::make('address_image_details')
                                    ->label('Image Details')
                                    ->content(function ($record) {
                                        if (!$record || !$record->user || !$record->user->verificationAddress) {
                                            return 'No address verification submitted';
                                        }
                                        
                                        $verificationAddress = $record->user->verificationAddress;
                                        if (!$verificationAddress->image_paths || empty($verificationAddress->image_paths)) {
                                            return 'No images uploaded';
                                        }
                                        
                                        $imageDetails = [];
                                        foreach ($verificationAddress->image_paths as $index => $imagePath) {
                                            if (Storage::disk('hetzner')->exists($imagePath)) {
                                                $size = Storage::disk('hetzner')->size($imagePath);
                                                $sizeFormatted = $size > 1024 * 1024 ? round($size / (1024 * 1024), 2) . ' MB' : round($size / 1024, 2) . ' KB';
                                                $imageDetails[] = "Image " . ($index + 1) . ": {$sizeFormatted}";
                                            }
                                        }
                                        
                                        return empty($imageDetails) ? 'No valid images found' : implode(', ', $imageDetails);
                                    }),
                                
                                // Static actions for first few images (simplified approach)
                                Actions::make([
                                    Action::make('view_address_image_1')
                                        ->label('View Image 1')
                                        ->icon('heroicon-o-eye')
                                        ->color('primary')
                                        ->url(function ($record) {
                                            if ($record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[0])) {
                                                return route('admin.verification-files', ['filename' => $record->user->verificationAddress->image_paths[0]]);
                                            }
                                            return '#';
                                        })
                                        ->openUrlInNewTab()
                                        ->visible(fn ($record) => $record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[0]) && Storage::disk('hetzner')->exists($record->user->verificationAddress->image_paths[0])),
                                    
                                    Action::make('view_address_image_2')
                                        ->label('View Image 2')
                                        ->icon('heroicon-o-eye')
                                        ->color('primary')
                                        ->url(function ($record) {
                                            if ($record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[1])) {
                                                return route('admin.verification-files', ['filename' => $record->user->verificationAddress->image_paths[1]]);
                                            }
                                            return '#';
                                        })
                                        ->openUrlInNewTab()
                                        ->visible(fn ($record) => $record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[1]) && Storage::disk('hetzner')->exists($record->user->verificationAddress->image_paths[1])),
                                    
                                    Action::make('view_address_image_3')
                                        ->label('View Image 3')
                                        ->icon('heroicon-o-eye')
                                        ->color('primary')
                                        ->url(function ($record) {
                                            if ($record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[2])) {
                                                return route('admin.verification-files', ['filename' => $record->user->verificationAddress->image_paths[2]]);
                                            }
                                            return '#';
                                        })
                                        ->openUrlInNewTab()
                                        ->visible(fn ($record) => $record && $record->user && $record->user->verificationAddress && isset($record->user->verificationAddress->image_paths[2]) && Storage::disk('hetzner')->exists($record->user->verificationAddress->image_paths[2])),
                                ]),
                            ])
                            ->visible(fn ($record) => $record->user && $record->user->verificationAddress),
                    ]),
                
                // Level Management Section
                Section::make('User Level Management')
                    ->description('View and manage user level based on verification status')
                    ->schema([
                        Placeholder::make('level_comparison')
                            ->label('Level Status')
                            ->content(function ($record) {
                                if (!$record || !$record->user) return 'No user record';
                                
                                $currentLevel = $record->user->user_level;
                                $calculatedLevel = $record->user_level; // This uses the getUserLevelAttribute accessor
                                
                                $levelMatch = $currentLevel === $calculatedLevel ? '✅' : '⚠️';
                                
                                return $levelMatch . ' ' . ($currentLevel === $calculatedLevel ? 'Levels match' : 'Levels do not match - sync needed');
                            }),
                        
                        Placeholder::make('current_level')
                            ->label('Current Level')
                            ->content(function ($record) {
                                if (!$record || !$record->user) return 'No user record';
                                return $record->user->user_level;
                            }),
                        
                        Placeholder::make('calculated_level')
                            ->label('Calculated Level')
                            ->content(function ($record) {
                                if (!$record || !$record->user) return 'No user record';
                                return $record->user_level;
                            }),
                        
                        Actions::make([
                            Action::make('sync_user_level')
                                ->label('Sync User Level')
                                ->icon('heroicon-o-arrow-path')
                                ->color('warning')
                                ->requiresConfirmation()
                                ->modalHeading('Sync User Level')
                                ->modalDescription(function ($record) {
                                    if (!$record || !$record->user) return 'No user record';
                                    
                                    $currentLevel = $record->user->user_level;
                                    $calculatedLevel = $record->user_level;
                                    
                                    return "This will update the user's level from '{$currentLevel}' to '{$calculatedLevel}' based on their verification status.";
                                })
                                ->modalSubmitActionLabel('Yes, Sync Level')
                                ->action(function ($record) {
                                    if ($record->user) {
                                        $oldLevel = $record->user->user_level;
                                        $record->updateUserLevel();
                                        $newLevel = $record->user->fresh()->user_level;
                                        
                                        \Filament\Notifications\Notification::make()
                                            ->title("User level updated from '{$oldLevel}' to '{$newLevel}' successfully")
                                            ->success()
                                            ->send();
                                    }
                                })
                                ->visible(function ($record) {
                                    if (!$record || !$record->user) return false;
                                    return $record->user->user_level !== $record->user_level;
                                }),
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

                TextColumn::make('user.verificationAddress.status')
                    ->label('Address Verification')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Not Submitted')
                    ->toggleable(),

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

                        \Filament\Notifications\Notification::make()
                            ->title('Verification approved successfully. User has been notified.')
                            ->success()
                            ->send();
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

                        \Filament\Notifications\Notification::make()
                            ->title('Verification rejected. User has been notified.')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (UserVerification $record) => $record->verification_status !== 'rejected'),
                Tables\Actions\Action::make('sync_user_level')
                    ->label('Sync Level')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Sync User Level')
                    ->modalDescription(function ($record) {
                        if (!$record || !$record->user) return 'No user record';
                        
                        $currentLevel = $record->user->user_level;
                        $calculatedLevel = $record->user_level;
                        
                        return "This will update the user's level from '{$currentLevel}' to '{$calculatedLevel}' based on their verification status.";
                    })
                    ->modalSubmitActionLabel('Yes, Sync Level')
                    ->action(function ($record) {
                        if ($record->user) {
                            $oldLevel = $record->user->user_level;
                            $record->updateUserLevel();
                            $newLevel = $record->user->fresh()->user_level;
                            
                            \Filament\Notifications\Notification::make()
                                ->title("User level updated from '{$oldLevel}' to '{$newLevel}' successfully")
                                ->success()
                                ->send();
                        }
                    })
                    ->visible(function ($record) {
                        if (!$record || !$record->user) return false;
                        return $record->user->user_level !== $record->user_level;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
                Tables\Actions\BulkAction::make('download_all_files')
                    ->label('Download All Files (ZIP)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(route('admin.verification-files.download-all'))
                    ->openUrlInNewTab()
                    ->requiresConfirmation()
                    ->modalHeading('Download All Verification Files')
                    ->modalDescription('This will create a ZIP file containing all user verification files organized by user ID. The process may take a few moments depending on the number of files.')
                    ->modalSubmitActionLabel('Download ZIP File'),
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

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('biometric_verified', false)->count();
    }
}
