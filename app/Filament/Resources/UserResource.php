<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Colors\Color;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use App\Services\TrustedMerchantService;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\DiscountCodeNotificationMail;
use App\Mail\UserSuspendedMail;
use App\Mail\UserUnsuspendedMail;
use App\Models\DiscountCode;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_admin', false)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_admin', false);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('username')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => bcrypt($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->visible(fn (string $context): bool => $context === 'create'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Account Type')
                    ->schema([
                        Forms\Components\Select::make('user_type')
                            ->options([
                                'personal' => 'Personal',
                                'company' => 'Company',
                            ])
                            ->default('personal')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('show_company_fields', $state === 'company')),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'personal'),
                        Forms\Components\TextInput::make('middle_name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'personal'),
                        Forms\Components\DatePicker::make('date_of_birth'),
                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ]),
                        Forms\Components\Select::make('locale')
                            ->options([
                                'en' => 'English',
                                'et' => 'Estonian',
                                'ru' => 'Russian',
                            ])
                            ->default('en')
                            ->required(),
                    ])
                    ->columns(3)
                    ->visible(fn ($get) => $get('user_type') !== 'company'),

                Forms\Components\Section::make('Company Information')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label('Company Name')
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'company'),
                        Forms\Components\TextInput::make('registration_number')
                            ->label('Registration Number')
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'company'),
                        Forms\Components\TextInput::make('vat_number')
                            ->label('VAT Number')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('legal_address')
                            ->label('Legal Address')
                            ->maxLength(1000)
                            ->rows(3)
                            ->required(fn ($get) => $get('user_type') === 'company'),
                        Forms\Components\Textarea::make('operational_address')
                            ->label('Operational Address')
                            ->maxLength(1000)
                            ->rows(3),
                        Forms\Components\TextInput::make('country_of_incorporation')
                            ->label('Country of Incorporation')
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'company'),
                        Forms\Components\TextInput::make('official_email')
                            ->label('Official Email')
                            ->email()
                            ->maxLength(255)
                            ->required(fn ($get) => $get('user_type') === 'company'),
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('Contact Phone')
                            ->tel()
                            ->maxLength(20)
                            ->helperText('Note: Phone verification for companies is handled through Company Phone Verification. This field is for reference only.')
                            ->visible(fn ($get, $record) => false), // Hide for companies - phone is in companyPhoneVerification
                        Forms\Components\TextInput::make('website_url')
                            ->label('Website URL')
                            ->url()
                            ->maxLength(500),
                        Forms\Components\TextInput::make('company_logo')
                            ->label('Company Logo URL')
                            ->url()
                            ->maxLength(500),
                    ])
                    ->columns(2)
                    ->visible(fn ($get) => $get('user_type') === 'company'),

                Forms\Components\Section::make('Security & Settings')
                    ->schema([
                        Forms\Components\Toggle::make('two_factor_enabled')
                            ->label('Two Factor Authentication')
                            ->default(false),
                        Forms\Components\Toggle::make('pin_enabled')
                            ->label('PIN Enabled')
                            ->default(false),
                        Forms\Components\TextInput::make('balance')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->default(0)
                            ->required(),
                        Forms\Components\Select::make('user_level')
                            ->options([
                                'starter' => 'Starter',
                                'intermediate' => 'Intermediate',
                                'advanced' => 'Advanced',
                                'trusted_merchant' => 'Trusted Merchant',
                            ])
                            ->default('starter'),
                        Forms\Components\TextInput::make('discount_percent')
                            ->label('Fee Discount (%)')
                            ->numeric()
                            ->suffix('%')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->helperText('Percentage discount on platform fees for this user'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Trusted Merchant Status')
                    ->schema([
                        Toggle::make('is_trusted_merchant')
                            ->label('Trusted Merchant')
                            ->default(false)
                            ->helperText('Special status for users with 98%+ success rate'),

                        TextInput::make('success_rate')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('%')
                            ->default(0)
                            ->helperText('Transaction success rate percentage'),

                        TextInput::make('total_transactions')
                            ->numeric()
                            ->default(0)
                            ->helperText('Total number of transactions'),

                        TextInput::make('successful_transactions')
                            ->numeric()
                            ->default(0)
                            ->helperText('Number of successful transactions'),

                        TextInput::make('monthly_limit')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01)
                            ->default(0)
                            ->helperText('Monthly transaction limit for trusted merchants'),
                    ])
                    ->columns(2)
                    ->collapsible(),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(fn($record) => $record->avatar),

                Tables\Columns\TextColumn::make('id')
                    ->label('User ID')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state + 5000)
                    ->weight(FontWeight::Bold)
                    ->color('primary'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('user_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'personal' => 'info',
                        'company' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'personal' => 'P',
                        'company' => 'C',
                        default => '?',
                    }),

                Tables\Columns\TextColumn::make('deletion_requested_at')
                    ->label('Delete')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '' => 'gray',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '' => 'N',
                        default => 'Y',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'A',
                        'suspended' => 'S',
                        default => '?',
                    }),

                Tables\Columns\TextColumn::make('user_level')
                    ->label('Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'starter' => 'gray',
                        'intermediate' => 'warning',
                        'advanced' => 'success',
                        'trusted_merchant' => 'purple',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'starter' => 'S',
                        'intermediate' => 'I',
                        'advanced' => 'A',
                        'trusted_merchant' => 'T',
                        default => '?',
                    }),

                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('Email')
                    ->boolean()
                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                Tables\Columns\IconColumn::make('phone_verified')
                    ->label('Phone')
                    ->getStateUsing(function($record) {
                        if ($record->user_type === 'company') {
                            return $record->companyPhoneVerification?->verified ?? false;
                        }
                        return $record->phoneVerification?->verified ?? false;
                    })
                    ->boolean()
                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                Tables\Columns\IconColumn::make('biometric_verified')
                    ->label('Bio')
                    ->getStateUsing(fn($record) => $record->verification?->verification_status === 'approved' ?? false)
                    ->boolean()
                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'success' : 'danger')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('balance')
                    ->money('EUR')
                    ->sortable()
                    ->color('success')
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('transactions_count')
                    ->label('Txs')
                    ->getStateUsing(fn($record) => $record->buyerTransactions()->count() + $record->sellerTransactions()->count())
                    ->badge()
                    ->color('info'),

                // Hidden by default columns
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Full Name')
                    ->getStateUsing(fn($record) => $record->getFullNameAttribute())
                    ->searchable(['first_name', 'last_name'])
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company Name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->visible(fn ($record) => $record && $record->user_type === 'company'),

                Tables\Columns\IconColumn::make('is_trusted_merchant')
                    ->label('Trusted Merchant')
                    ->boolean()
                    ->icon(fn ($state) => $state ? 'heroicon-o-star' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'warning' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('success_rate')
                    ->label('Success Rate')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '%' : 'N/A')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('discount_percent')
                    ->label('Fee Discount')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '%' : '0%')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('roles.name')
                    ->badge()
                    ->separator(', ')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                    ]),

                SelectFilter::make('user_type')
                    ->label('Account Type')
                    ->options([
                        'personal' => 'Personal',
                        'company' => 'Company',
                    ]),

                SelectFilter::make('user_level')
                    ->options([
                        'starter' => 'Starter',
                        'intermediate' => 'Intermediate',
                        'advanced' => 'Advanced',
                        'trusted_merchant' => 'Trusted Merchant',
                    ]),

                TernaryFilter::make('email_verified_at')
                    ->label('Email Verified')
                    ->nullable(),

                TernaryFilter::make('phone_verified')
                    ->label('Phone Verified')
                    ->queries(
                        true: fn (Builder $query) => $query->where(function ($q) {
                            $q->whereHas('phoneVerification', fn ($subQ) => $subQ->where('verified', true))
                              ->orWhereHas('companyPhoneVerification', fn ($subQ) => $subQ->where('verified', true));
                        }),
                        false: fn (Builder $query) => $query->where(function ($q) {
                            $q->where(function ($subQ) {
                                $subQ->whereDoesntHave('phoneVerification')
                                     ->whereDoesntHave('companyPhoneVerification');
                            })->orWhereHas('phoneVerification', fn ($subQ) => $subQ->where('verified', false))
                              ->orWhereHas('companyPhoneVerification', fn ($subQ) => $subQ->where('verified', false));
                        }),
                    ),

                TernaryFilter::make('biometric_verified')
                    ->label('Biometric Verified')
                    ->queries(
                        true: fn (Builder $query) => $query->whereHas('verification', fn ($q) => $q->where('verification_status', 'approved')),
                        false: fn (Builder $query) => $query->whereDoesntHave('verification')->orWhereHas('verification', fn ($q) => $q->where('verification_status', 'pending')),
                    ),

                TernaryFilter::make('is_trusted_merchant')
                    ->label('Trusted Merchant Status'),

                SelectFilter::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload(),
            ])
            ->actions([
                ActionGroup::make([
                    // Tables\Actions\ViewAction::make(),
                    // Tables\Actions\EditAction::make(),

                    Action::make('verify address')
                        ->label('Verify Address')
                        ->icon('heroicon-o-map-pin')
                        ->color('info')
                        ->action(function ($record) {
                            $record->addresses->where('status', 'pending')->each(function ($address) {
                                $address->update([
                                    'status' => 'verified',
                                ]);
                            });

                            $record->verification->updateUserLevel();
                        }),

                    Action::make('verify email')
                        ->label('Verify Email')
                        ->icon('heroicon-o-envelope')
                        ->color('info')
                        ->action(function ($record) {
                            $record->email_verified_at = now();
                            $record->save();

                            if ($record->verification) {
                                $record->verification->updateUserLevel();
                            }

                            \Filament\Notifications\Notification::make()
                                ->title('Email Verified')
                                ->success()
                                ->send();
                        }),

                    Action::make('verify mobile')
                        ->label('Verify Mobile')
                        ->icon('heroicon-o-phone')
                        ->color('info')
                        ->action(function ($record) {
                            if ($record->user_type === 'company') {
                                if ($record->companyPhoneVerification) {
                                    $record->companyPhoneVerification->update([
                                        'verified' => true,
                                    ]);
                                } else {
                                    \Filament\Notifications\Notification::make()
                                        ->title('No Company Phone Verification Found')
                                        ->warning()
                                        ->send();
                                    return;
                                }
                            } else {
                                if ($record->phoneVerification) {
                                    $record->phoneVerification->update([
                                        'verified' => true,
                                    ]);
                                } else {
                                    \Filament\Notifications\Notification::make()
                                        ->title('No Phone Verification Found')
                                        ->warning()
                                        ->send();
                                    return;
                                }
                            }

                            if ($record->verification) {
                                $record->verification->updateUserLevel();
                            }

                            \Filament\Notifications\Notification::make()
                                ->title('Mobile Verified')
                                ->success()
                                ->send();

                        }),

                    Action::make('approve_trusted_merchant')
                        ->label('Approve Trusted Merchant')
                        ->icon('heroicon-o-star')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Trusted Merchant')
                        ->modalDescription('Are you sure you want to approve this user as a trusted merchant? This will give them higher transaction limits and lower commission rates.')
                        ->modalSubmitActionLabel('Approve')
                        ->visible(fn ($record) => !$record->is_trusted_merchant)
                        ->action(function ($record) {
                            $service = new TrustedMerchantService();
                            $eligibility = $service->checkEligibility($record);

                            if (!$eligibility['eligible']) {
                                throw new \Exception('User is not eligible: ' . implode(', ', $eligibility['reasons']));
                            }

                            $service->approveTrustedMerchant($record, \Illuminate\Support\Facades\Auth::user());

                            \Filament\Notifications\Notification::make()
                                ->title('Trusted Merchant Approved')
                                ->success()
                                ->send();
                        }),

                    Action::make('revoke_trusted_merchant')
                        ->label('Revoke Trusted Merchant')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Revoke Trusted Merchant')
                        ->modalDescription('Are you sure you want to revoke trusted merchant status from this user?')
                        ->modalSubmitActionLabel('Revoke')
                        ->visible(fn ($record) => $record->is_trusted_merchant)
                        ->action(function ($record) {
                            $service = new TrustedMerchantService();
                            $service->revokeTrustedMerchant($record);

                            \Filament\Notifications\Notification::make()
                                ->title('Trusted Merchant Status Revoked')
                                ->success()
                                ->send();
                        }),

                    Action::make('check_eligibility')
                        ->label('Check Trusted Merchant Eligibility')
                        ->icon('heroicon-o-magnifying-glass')
                        ->color('info')
                        ->visible(fn ($record) => !$record->is_trusted_merchant)
                        ->action(function ($record) {
                            $service = new TrustedMerchantService();
                            $eligibility = $service->checkEligibility($record);

                            $message = $eligibility['eligible']
                                ? 'User is eligible for trusted merchant status!'
                                : 'User is not eligible: ' . implode(', ', $eligibility['reasons']);

                            $type = $eligibility['eligible'] ? 'success' : 'warning';

                            \Filament\Notifications\Notification::make()
                                ->title('Eligibility Check')
                                ->body($message)
                                ->{$type}()
                                ->send();
                        }),

                    Action::make('suspend')
                        ->label('Suspend User')
                        ->icon('heroicon-o-no-symbol')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Suspend User')
                        ->modalDescription('Are you sure you want to suspend this user? They will not be able to log in and will receive a notification email.')
                        ->modalSubmitActionLabel('Suspend')
                        ->form([
                            Forms\Components\Textarea::make('reason')
                                ->label('Suspension Reason')
                                ->placeholder('Enter the reason for suspension...')
                                ->rows(3)
                                ->required(),
                        ])
                        ->visible(fn ($record) => $record->isActive())
                        ->action(function ($record, array $data) {
                            $record->suspend($data['reason']);

                            // Send email notification to user
                            try {
                                // Set the user's locale for the email
                                app()->setLocale($record->locale ?? 'en');

                                Mail::to($record->email)->send(new UserSuspendedMail($record, $data['reason']));

                                \Filament\Notifications\Notification::make()
                                    ->title('User Suspended')
                                    ->body('User has been suspended and notification email sent.')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                \Filament\Notifications\Notification::make()
                                    ->title('User Suspended')
                                    ->body('User has been suspended but email notification failed: ' . $e->getMessage())
                                    ->warning()
                                    ->send();
                            }
                        }),

                    Action::make('unsuspend')
                        ->label('Unsuspend User')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Unsuspend User')
                        ->modalDescription('Are you sure you want to unsuspend this user? They will be able to log in again.')
                        ->modalSubmitActionLabel('Unsuspend')
                        ->visible(fn ($record) => $record->isSuspended())
                        ->action(function ($record) {
                            $record->unsuspend();

                            // Send email notification to user
                            try {
                                // Set the user's locale for the email
                                app()->setLocale($record->locale ?? 'en');

                                Mail::to($record->email)->send(new UserUnsuspendedMail($record));

                                \Filament\Notifications\Notification::make()
                                    ->title('User Unsuspended')
                                    ->body('User has been unsuspended and notification email sent.')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                \Filament\Notifications\Notification::make()
                                    ->title('User Unsuspended')
                                    ->body('User has been unsuspended but email notification failed: ' . $e->getMessage())
                                    ->warning()
                                    ->send();
                            }
                        }),

                    Action::make('delete_user')
                        ->label('Delete User')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Delete User Permanently')
                        ->modalDescription('Are you sure you want to permanently delete this user? This will delete all their data except transactions. This action cannot be undone.')
                        ->modalSubmitActionLabel('Delete Permanently')
                        ->action(function ($record) {
                            try {
                                // Start database transaction
                                DB::beginTransaction();

                                $userName = $record->name;
                                $userEmail = $record->email;

                                // 1. Delete related data (except transactions)
                                $record->verification()->delete();
                                $record->phoneVerification()->delete();
                                $record->companyPhoneVerification()->delete();
                                $record->supportTickets()->delete();
                                $record->addresses()->delete();
                                $record->verificationAddress()->delete();
                                $record->devices()->delete();
                                $record->walletTransactions()->delete();
                                $record->walletInvoices()->delete();
                                $record->transactionInvoices()->delete();
                                $record->bankAccounts()->delete();
                                $record->notifications()->delete();
                                $record->fcmTokens()->delete();
                                $record->givenFeedbacks()->delete();
                                $record->receivedFeedbacks()->delete();

                                // 2. Handle transactions - set user references to null
                                // Update buyer transactions
                                \App\Models\Transaction::where('buyer_id', $record->id)
                                    ->update(['buyer_id' => null]);

                                // Update seller transactions
                                \App\Models\Transaction::where('seller_id', $record->id)
                                    ->update(['seller_id' => null]);

                                // Update created transactions
                                \App\Models\Transaction::where('created_by_user_id', $record->id)
                                    ->update(['created_by_user_id' => null]);

                                // 3. Delete the user
                                $record->delete();

                                DB::commit();

                                \Filament\Notifications\Notification::make()
                                    ->title('User Deleted Successfully')
                                    ->body("User '{$userName}' ({$userEmail}) has been permanently deleted.")
                                    ->success()
                                    ->send();

                                // Redirect to index page
                                return redirect()->route('filament.admin.resources.users.index');

                            } catch (\Exception $e) {
                                DB::rollBack();

                                \Filament\Notifications\Notification::make()
                                    ->title('Error Deleting User')
                                    ->body('Failed to delete user: ' . $e->getMessage())
                                    ->danger()
                                    ->send();

                                throw $e;
                            }
                        }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('send_discount_code')
                        ->label('Send Discount Code')
                        ->icon('heroicon-o-gift')
                        ->color('success')
                        ->form([
                            Forms\Components\Select::make('discount_code_id')
                                ->label('Select Discount Code')
                                ->options(function () {
                                    return DiscountCode::where('status', 'active')
                                        ->get()
                                        ->mapWithKeys(function ($code) {
                                            $label = "{$code->code} - {$code->name} ({$code->discount_percentage}% off)";
                                            if ($code->type === 'time_based' && $code->valid_until) {
                                                $label .= " - Valid until " . $code->valid_until->format('M d, Y');
                                            }
                                            return [$code->id => $label];
                                        });
                                })
                                ->searchable()
                                ->required()
                                ->helperText('Choose the discount code to send to selected users'),
                        ])
                        ->action(function (array $data, Collection $records) {
                            $discountCode = DiscountCode::find($data['discount_code_id']);

                            if (!$discountCode) {
                                return;
                            }

                            foreach ($records as $user) {
                                // Send email to user with discount code
                                Mail::to($user->email)->send(new DiscountCodeNotificationMail($user, $discountCode));
                            }

                            Notification::make()
                                ->title('Discount codes sent successfully')
                                ->body("Sent '{$discountCode->name}' to " . count($records) . " users")
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Send Discount Code to Selected Users')
                        ->modalDescription("This will send the selected discount code to the selected users via email.")
                        ->modalSubmitActionLabel('Send Codes'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('User Information')
                    ->schema([
                        Infolists\Components\Split::make([
                            Infolists\Components\Grid::make(2)
                                ->schema([
                                    Infolists\Components\Group::make([
                                        Infolists\Components\TextEntry::make('name')
                                            ->weight(FontWeight::Bold),
                                        Infolists\Components\TextEntry::make('email')
                                            ->copyable(),
                                        Infolists\Components\TextEntry::make('username'),
                                        Infolists\Components\TextEntry::make('full_name')
                                            ->getStateUsing(fn($record) => $record->getFullNameAttribute() ?: 'Not provided'),
                                        Infolists\Components\TextEntry::make('status')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'active' => 'success',
                                                'suspended' => 'danger',
                                                default => 'gray',
                                            })
                                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                                'active' => 'Active',
                                                'suspended' => 'Suspended',
                                                default => 'Unknown',
                                            }),
                                        Infolists\Components\TextEntry::make('deletion_requested_at')
                                            ->date()
                                            ->label('Delete')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                '' => 'gray',
                                                default => 'danger',
                                            })
                                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                                '' => 'No',
                                                default => 'Yes at : '. $state,
                                            }),
                                    ]),
                                    Infolists\Components\Group::make([
                                        Infolists\Components\TextEntry::make('user_level')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'starter' => 'gray',
                                                'intermediate' => 'warning',
                                                'advanced' => 'success',
                                                'trusted_merchant' => 'purple',
                                                default => 'gray',
                                            }),
                                        Infolists\Components\TextEntry::make('balance')
                                            ->money('EUR')
                                            ->color('success'),
                                        Infolists\Components\TextEntry::make('discount_percent')
                                            ->label('Fee Discount')
                                            ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '%' : '0%')
                                            ->badge()
                                            ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),
                                        Infolists\Components\TextEntry::make('locale'),
                                        Infolists\Components\TextEntry::make('date_of_birth')
                                            ->date(),
                                    ]),
                                ]),
                            Infolists\Components\ImageEntry::make('avatar')
                                ->circular()
                                ->size(80)
                                ->grow(false),
                        ]),
                    ]),

                Infolists\Components\Section::make('Verification Status')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\IconEntry::make('email_verified_at')
                                    ->label('Email Verified')
                                    ->boolean()
                                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                                Infolists\Components\IconEntry::make('phone_verified')
                                    ->label('Phone Verified')
                                    ->getStateUsing(function($record) {
                                        if ($record->user_type === 'company') {
                                            return $record->companyPhoneVerification?->verified ?? false;
                                        }
                                        return $record->phoneVerification?->verified ?? false;
                                    })
                                    ->boolean()
                                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                                Infolists\Components\IconEntry::make('biometric_verified')
                                    ->label('Biometric Verified')
                                    ->getStateUsing(fn($record) => $record->verification?->verification_status === 'approved' ?? false)
                                    ->boolean()
                                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                                Infolists\Components\IconEntry::make('address_verified')
                                    ->label('Address Verified')
                                    ->getStateUsing(fn($record) => $record->addresses->where('status', 'verified')->count() > 0 ?? false)
                                    ->boolean()
                                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'danger'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Account Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('user_type')
                            ->label('Account Type')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'personal' => 'info',
                                'company' => 'warning',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'personal' => 'Personal',
                                'company' => 'Company',
                                default => 'Unknown',
                            }),
                    ]),

                Infolists\Components\Section::make('Personal Information')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('first_name'),
                                Infolists\Components\TextEntry::make('middle_name'),
                                Infolists\Components\TextEntry::make('last_name'),
                                Infolists\Components\TextEntry::make('date_of_birth')
                                    ->date(),
                                Infolists\Components\TextEntry::make('gender')
                                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                                Infolists\Components\TextEntry::make('locale')
                                    ->formatStateUsing(fn ($state) => match($state) {
                                        'en' => 'English',
                                        'et' => 'Estonian',
                                        'ru' => 'Russian',
                                        default => $state
                                    }),
                            ]),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => $record && $record->user_type !== 'company'),

                Infolists\Components\Section::make('Company Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('company_name')
                                    ->label('Company Name'),
                                Infolists\Components\TextEntry::make('registration_number')
                                    ->label('Registration Number'),
                                Infolists\Components\TextEntry::make('vat_number')
                                    ->label('VAT Number'),
                                Infolists\Components\TextEntry::make('country_of_incorporation')
                                    ->label('Country of Incorporation'),
                                Infolists\Components\TextEntry::make('official_email')
                                    ->label('Official Email')
                                    ->copyable(),
                                Infolists\Components\TextEntry::make('contact_phone')
                                    ->label('Contact Phone')
                                    ->getStateUsing(function($record) {
                                        if ($record->user_type === 'company' && $record->companyPhoneVerification) {
                                            $phone = $record->companyPhoneVerification->phone_number ?? '';
                                            $countryCode = $record->companyPhoneVerification->country_code ?? '';
                                            if ($phone) {
                                                return $countryCode ? "{$countryCode} {$phone}" : $phone;
                                            }
                                        }
                                        return $record->contact_phone;
                                    })
                                    ->copyable(),
                                Infolists\Components\TextEntry::make('website_url')
                                    ->label('Website URL')
                                    ->url(fn ($state) => $state),
                                Infolists\Components\TextEntry::make('company_logo')
                                    ->label('Company Logo URL')
                                    ->url(fn ($state) => $state),
                            ]),
                        Infolists\Components\TextEntry::make('legal_address')
                            ->label('Legal Address')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('operational_address')
                            ->label('Operational Address')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => $record && $record->user_type === 'company'),

                Infolists\Components\Section::make('Security Settings')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\IconEntry::make('two_factor_enabled')
                                    ->label('Two Factor Authentication')
                                    ->boolean(),
                                Infolists\Components\IconEntry::make('pin_enabled')
                                    ->label('PIN Enabled')
                                    ->boolean(),
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Account Status')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'active' => 'success',
                                        'suspended' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'active' => 'Active',
                                        'suspended' => 'Suspended',
                                        default => 'Unknown',
                                    }),
                                Infolists\Components\TextEntry::make('suspended_at')
                                    ->label('Suspended At')
                                    ->dateTime()
                                    ->visible(fn ($record) => $record->isSuspended()),
                            ]),
                        Infolists\Components\TextEntry::make('suspension_reason')
                            ->label('Suspension Reason')
                            ->visible(fn ($record) => $record->isSuspended() && $record->suspension_reason)
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => $record->isSuspended()),

                Infolists\Components\Section::make('Statistics')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_transactions_count')
                                    ->label('As Buyer')
                                    ->getStateUsing(fn($record) => $record->buyerTransactions()->count())
                                    ->badge()
                                    ->color('info'),

                                Infolists\Components\TextEntry::make('seller_transactions_count')
                                    ->label('As Seller')
                                    ->getStateUsing(fn($record) => $record->sellerTransactions()->count())
                                    ->badge()
                                    ->color('warning'),

                                Infolists\Components\TextEntry::make('wallet_transactions_count')
                                    ->label('Wallet Transactions')
                                    ->getStateUsing(fn($record) => $record->walletTransactions()->count())
                                    ->badge()
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('support_tickets_count')
                                    ->label('Support Tickets')
                                    ->getStateUsing(fn($record) => $record->supportTickets()->count())
                                    ->badge()
                                    ->color('gray'),
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Timestamps')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('updated_at')
                                    ->dateTime(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AddressesRelationManager::class,
            RelationManagers\TransactionsRelationManager::class,
            RelationManagers\WalletTransactionsRelationManager::class,
            RelationManagers\BankAccountsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
