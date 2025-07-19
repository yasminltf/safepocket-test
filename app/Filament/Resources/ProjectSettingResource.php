<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectSettingResource\Pages;
use App\Models\ProjectSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\IconColumn;

class ProjectSettingResource extends Resource
{
    protected static ?string $model = ProjectSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Project Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Project Setting';

    protected static ?string $pluralModelLabel = 'Project Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Settings')
                    ->tabs([
                        // Company Information Tab
                        Tabs\Tab::make('Company Information')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Section::make('Basic Information')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('company_name')
                                                    ->label('Company Name')
                                                    ->required()
                                                    ->maxLength(255),
                                                TextInput::make('company_email')
                                                    ->label('Company Email')
                                                    ->email()
                                                    ->maxLength(255),
                                                TextInput::make('company_phone')
                                                    ->label('Company Phone')
                                                    ->tel()
                                                    ->maxLength(255),
                                                TextInput::make('company_website')
                                                    ->label('Company Website')
                                                    ->url()
                                                    ->maxLength(255),
                                            ]),
                                        Textarea::make('company_address')
                                            ->label('Company Address')
                                            ->rows(3),
                                        Grid::make(4)
                                            ->schema([
                                                TextInput::make('company_city')
                                                    ->label('City')
                                                    ->maxLength(255),
                                                TextInput::make('company_state')
                                                    ->label('State/Province')
                                                    ->maxLength(255),
                                                TextInput::make('company_zip_code')
                                                    ->label('ZIP/Postal Code')
                                                    ->maxLength(255),
                                                TextInput::make('company_country')
                                                    ->label('Country')
                                                    ->maxLength(255),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('company_registration_number')
                                                    ->label('Registration Number')
                                                    ->maxLength(255),
                                                TextInput::make('company_tax_id')
                                                    ->label('Tax ID')
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                
                                Section::make('Branding')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('company_logo_path')
                                                    ->label('Company Logo')
                                                    ->image()
                                                    ->directory('company-assets')
                                                    ->visibility('public'),
                                                FileUpload::make('company_favicon_path')
                                                    ->label('Company Favicon')
                                                    ->image()
                                                    ->directory('company-assets')
                                                    ->visibility('public'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                ColorPicker::make('primary_color')
                                                    ->label('Primary Color')
                                                    ->default('#22D15E'),
                                                ColorPicker::make('secondary_color')
                                                    ->label('Secondary Color')
                                                    ->default('#1A1A1A'),
                                            ]),
                                    ]),
                                
                                Section::make('Contact Information')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('support_email')
                                                    ->label('Support Email')
                                                    ->email()
                                                    ->maxLength(255),
                                                TextInput::make('support_phone')
                                                    ->label('Support Phone')
                                                    ->tel()
                                                    ->maxLength(255),
                                                TextInput::make('noreply_email')
                                                    ->label('No-Reply Email')
                                                    ->email()
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                
                                Section::make('Social Media')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('facebook_url')
                                                    ->label('Facebook URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('twitter_url')
                                                    ->label('Twitter URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('instagram_url')
                                                    ->label('Instagram URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('linkedin_url')
                                                    ->label('LinkedIn URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('youtube_url')
                                                    ->label('YouTube URL')
                                                    ->url()
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                            ]),
                        
                        // Commission Settings Tab
                        Tabs\Tab::make('Commission Settings')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                Section::make('Commission Rates')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('commission_rate_tier1')
                                                    ->label('Tier 1 Rate (%)')
                                                    ->numeric()
                                                    ->default(3.00)
                                                    ->step(0.01)
                                                    ->suffix('%'),
                                                TextInput::make('commission_tier1_max')
                                                    ->label('Tier 1 Max Amount')
                                                    ->numeric()
                                                    ->default(100.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('commission_rate_tier2')
                                                    ->label('Tier 2 Rate (%)')
                                                    ->numeric()
                                                    ->default(2.50)
                                                    ->step(0.01)
                                                    ->suffix('%'),
                                                TextInput::make('commission_tier2_max')
                                                    ->label('Tier 2 Max Amount')
                                                    ->numeric()
                                                    ->default(500.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('commission_rate_tier3')
                                                    ->label('Tier 3 Rate (%)')
                                                    ->numeric()
                                                    ->default(2.00)
                                                    ->step(0.01)
                                                    ->suffix('%'),
                                                TextInput::make('commission_tier3_max')
                                                    ->label('Tier 3 Max Amount')
                                                    ->numeric()
                                                    ->default(1000.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('commission_rate_tier4')
                                                    ->label('Tier 4 Rate (%)')
                                                    ->numeric()
                                                    ->default(1.50)
                                                    ->step(0.01)
                                                    ->suffix('%'),
                                                TextInput::make('minimum_commission')
                                                    ->label('Minimum Commission')
                                                    ->numeric()
                                                    ->default(2.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                    ]),
                            ]),
                        
                        // Transaction Settings Tab
                        Tabs\Tab::make('Transaction Settings')
                            ->icon('heroicon-o-arrows-right-left')
                            ->schema([
                                Section::make('Time Settings')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('default_confirmation_time_hours')
                                                    ->label('Default Confirmation Time (Hours)')
                                                    ->numeric()
                                                    ->default(48)
                                                    ->minValue(1),
                                                TextInput::make('default_shipping_time_hours')
                                                    ->label('Default Shipping Time (Hours)')
                                                    ->numeric()
                                                    ->default(72)
                                                    ->minValue(1),
                                                TextInput::make('default_payment_deadline_hours')
                                                    ->label('Default Payment Deadline (Hours)')
                                                    ->numeric()
                                                    ->default(24)
                                                    ->minValue(1),
                                            ]),
                                    ]),
                                
                                Section::make('Amount Limits')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('minimum_transaction_amount')
                                                    ->label('Minimum Transaction Amount')
                                                    ->numeric()
                                                    ->default(1.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                                TextInput::make('maximum_transaction_amount')
                                                    ->label('Maximum Transaction Amount')
                                                    ->numeric()
                                                    ->default(10000.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                    ]),
                            ]),
                        
                        // Payment Settings Tab
                        Tabs\Tab::make('Payment Settings')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Section::make('Payment Methods')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                Toggle::make('wallet_payments_enabled')
                                                    ->label('Wallet Payments')
                                                    ->default(true),
                                                Toggle::make('bank_transfer_enabled')
                                                    ->label('Bank Transfer')
                                                    ->default(true),
                                                Toggle::make('invoice_payments_enabled')
                                                    ->label('Invoice Payments')
                                                    ->default(true),
                                            ]),
                                    ]),
                                
                                Section::make('Deposit Limits')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('minimum_deposit_amount')
                                                    ->label('Minimum Deposit Amount')
                                                    ->numeric()
                                                    ->default(10.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                                TextInput::make('maximum_deposit_amount')
                                                    ->label('Maximum Deposit Amount')
                                                    ->numeric()
                                                    ->default(5000.00)
                                                    ->step(0.01)
                                                    ->prefix('€'),
                                            ]),
                                    ]),
                            ]),
                        
                        // Email Settings Tab
                        Tabs\Tab::make('Email Settings')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('SMTP Configuration')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('smtp_host')
                                                    ->label('SMTP Host')
                                                    ->maxLength(255),
                                                TextInput::make('smtp_port')
                                                    ->label('SMTP Port')
                                                    ->numeric()
                                                    ->default(587),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('smtp_username')
                                                    ->label('SMTP Username')
                                                    ->maxLength(255),
                                                TextInput::make('smtp_password')
                                                    ->label('SMTP Password')
                                                    ->password()
                                                    ->maxLength(255),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                Select::make('smtp_encryption')
                                                    ->label('SMTP Encryption')
                                                    ->options([
                                                        'tls' => 'TLS',
                                                        'ssl' => 'SSL',
                                                        'none' => 'None',
                                                    ])
                                                    ->default('tls'),
                                                TextInput::make('mail_from_address')
                                                    ->label('From Email Address')
                                                    ->email()
                                                    ->maxLength(255),
                                            ]),
                                        TextInput::make('mail_from_name')
                                            ->label('From Name')
                                            ->maxLength(255),
                                    ]),
                                
                                Section::make('Brevo API Configuration')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('brevo_api_key')
                                                    ->label('Brevo API Key')
                                                    ->password()
                                                    ->maxLength(255),
                                                TextInput::make('brevo_sender_email')
                                                    ->label('Brevo Sender Email')
                                                    ->email()
                                                    ->maxLength(255),
                                            ]),
                                        TextInput::make('brevo_sender_name')
                                            ->label('Brevo Sender Name')
                                            ->maxLength(255),
                                    ]),
                            ]),
                        
                        // Security Settings Tab
                        Tabs\Tab::make('Security Settings')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Section::make('Authentication')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Toggle::make('two_factor_required')
                                                    ->label('Require Two-Factor Authentication')
                                                    ->default(false),
                                                Toggle::make('pin_required')
                                                    ->label('Require PIN')
                                                    ->default(false),
                                            ]),
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('session_timeout_minutes')
                                                    ->label('Session Timeout (Minutes)')
                                                    ->numeric()
                                                    ->default(120)
                                                    ->minValue(1),
                                                TextInput::make('max_login_attempts')
                                                    ->label('Max Login Attempts')
                                                    ->numeric()
                                                    ->default(5)
                                                    ->minValue(1),
                                                TextInput::make('lockout_duration_minutes')
                                                    ->label('Lockout Duration (Minutes)')
                                                    ->numeric()
                                                    ->default(30)
                                                    ->minValue(1),
                                            ]),
                                    ]),
                            ]),
                        
                        // Notification Settings Tab
                        Tabs\Tab::make('Notification Settings')
                            ->icon('heroicon-o-bell')
                            ->schema([
                                Section::make('Notification Channels')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                Toggle::make('email_notifications_enabled')
                                                    ->label('Email Notifications')
                                                    ->default(true),
                                                Toggle::make('push_notifications_enabled')
                                                    ->label('Push Notifications')
                                                    ->default(true),
                                                Toggle::make('sms_notifications_enabled')
                                                    ->label('SMS Notifications')
                                                    ->default(false),
                                            ]),
                                    ]),
                            ]),
                        
                        // Maintenance Settings Tab
                        Tabs\Tab::make('Maintenance Settings')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Section::make('Maintenance Mode')
                                    ->schema([
                                        Toggle::make('maintenance_mode')
                                            ->label('Enable Maintenance Mode')
                                            ->default(false),
                                        Textarea::make('maintenance_message')
                                            ->label('Maintenance Message')
                                            ->rows(3),
                                        Grid::make(2)
                                            ->schema([
                                                DateTimePicker::make('maintenance_start_time')
                                                    ->label('Maintenance Start Time'),
                                                DateTimePicker::make('maintenance_end_time')
                                                    ->label('Maintenance End Time'),
                                            ]),
                                    ]),
                            ]),
                        
                        // Legal Settings Tab
                        Tabs\Tab::make('Legal Settings')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Legal Documents')
                                    ->schema([
                                        RichEditor::make('terms_of_service')
                                            ->label('Terms of Service')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                            ]),
                                        RichEditor::make('privacy_policy')
                                            ->label('Privacy Policy')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                            ]),
                                        RichEditor::make('refund_policy')
                                            ->label('Refund Policy')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                            ]),
                                        RichEditor::make('shipping_policy')
                                            ->label('Shipping Policy')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('terms_version')
                                                    ->label('Terms Version')
                                                    ->maxLength(255),
                                                TextInput::make('privacy_version')
                                                    ->label('Privacy Version')
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                            ]),
                        
                        // Analytics Settings Tab
                        Tabs\Tab::make('Analytics Settings')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Section::make('Tracking Codes')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('google_analytics_id')
                                                    ->label('Google Analytics ID')
                                                    ->maxLength(255),
                                                TextInput::make('facebook_pixel_id')
                                                    ->label('Facebook Pixel ID')
                                                    ->maxLength(255),
                                            ]),
                                        Textarea::make('custom_tracking_code')
                                            ->label('Custom Tracking Code')
                                            ->rows(4)
                                            ->helperText('Add custom JavaScript tracking code here'),
                                    ]),
                            ]),
                        
                        // API Settings Tab
                        Tabs\Tab::make('API Settings')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Section::make('API Configuration')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('api_rate_limit')
                                                    ->label('API Rate Limit')
                                                    ->default('60,1')
                                                    ->helperText('Format: requests,minutes'),
                                                TextInput::make('api_version')
                                                    ->label('API Version')
                                                    ->default('v1')
                                                    ->maxLength(255),
                                            ]),
                                        Toggle::make('api_enabled')
                                            ->label('Enable API')
                                            ->default(true),
                                    ]),
                            ]),
                        
                        // Localization Settings Tab
                        Tabs\Tab::make('Localization Settings')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make('Language & Currency')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Select::make('default_language')
                                                    ->label('Default Language')
                                                    ->options([
                                                        'en' => 'English',
                                                        'et' => 'Estonian',
                                                        'ru' => 'Russian',
                                                    ])
                                                    ->default('en'),
                                                Select::make('currency')
                                                    ->label('Currency')
                                                    ->options([
                                                        'EUR' => 'Euro (€)',
                                                        'USD' => 'US Dollar ($)',
                                                        'GBP' => 'British Pound (£)',
                                                    ])
                                                    ->default('EUR'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('currency_symbol')
                                                    ->label('Currency Symbol')
                                                    ->default('€')
                                                    ->maxLength(10),
                                                Select::make('timezone')
                                                    ->label('Timezone')
                                                    ->options([
                                                        'UTC' => 'UTC',
                                                        'Europe/Tallinn' => 'Europe/Tallinn',
                                                        'Europe/London' => 'Europe/London',
                                                        'America/New_York' => 'America/New_York',
                                                    ])
                                                    ->default('UTC'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('date_format')
                                                    ->label('Date Format')
                                                    ->default('Y-m-d')
                                                    ->maxLength(255),
                                                TextInput::make('time_format')
                                                    ->label('Time Format')
                                                    ->default('H:i:s')
                                                    ->maxLength(255),
                                            ]),
                                        KeyValue::make('supported_languages')
                                            ->label('Supported Languages')
                                            ->keyLabel('Language Code')
                                            ->valueLabel('Language Name')
                                            ->default([
                                                'en' => 'English',
                                                'et' => 'Estonian',
                                                'ru' => 'Russian',
                                            ]),
                                    ]),
                            ]),
                        
                        // Advanced Settings Tab
                        Tabs\Tab::make('Advanced Settings')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                Section::make('Cache & Performance')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('cache_ttl_minutes')
                                                    ->label('Cache TTL (Minutes)')
                                                    ->numeric()
                                                    ->default(60)
                                                    ->minValue(1),
                                                Toggle::make('redis_enabled')
                                                    ->label('Enable Redis')
                                                    ->default(false),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('redis_host')
                                                    ->label('Redis Host')
                                                    ->maxLength(255)
                                                    ->visible(fn (Get $get): bool => $get('redis_enabled')),
                                                TextInput::make('redis_port')
                                                    ->label('Redis Port')
                                                    ->numeric()
                                                    ->default(6379)
                                                    ->visible(fn (Get $get): bool => $get('redis_enabled')),
                                            ]),
                                    ]),
                                
                                Section::make('File Upload Settings')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('max_file_size_mb')
                                                    ->label('Max File Size (MB)')
                                                    ->numeric()
                                                    ->default(5)
                                                    ->minValue(1),
                                                Select::make('file_storage_driver')
                                                    ->label('File Storage Driver')
                                                    ->options([
                                                        'local' => 'Local',
                                                        's3' => 'Amazon S3',
                                                        'gcs' => 'Google Cloud Storage',
                                                    ])
                                                    ->default('local'),
                                            ]),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('aws_s3_bucket')
                                                    ->label('AWS S3 Bucket')
                                                    ->maxLength(255)
                                                    ->visible(fn (Get $get): bool => $get('file_storage_driver') === 's3'),
                                                TextInput::make('aws_s3_region')
                                                    ->label('AWS S3 Region')
                                                    ->maxLength(255)
                                                    ->visible(fn (Get $get): bool => $get('file_storage_driver') === 's3'),
                                            ]),
                                        KeyValue::make('allowed_file_types')
                                            ->label('Allowed File Types')
                                            ->default([
                                                'jpg' => 'JPEG Image',
                                                'jpeg' => 'JPEG Image',
                                                'png' => 'PNG Image',
                                                'gif' => 'GIF Image',
                                                'pdf' => 'PDF Document',
                                            ]),
                                    ]),
                                
                                Section::make('Firebase Settings')
                                    ->schema([
                                        Textarea::make('firebase_config')
                                            ->label('Firebase Configuration (JSON)')
                                            ->rows(6)
                                            ->helperText('Paste your Firebase configuration JSON here'),
                                        TextInput::make('firebase_server_key')
                                            ->label('Firebase Server Key')
                                            ->password()
                                            ->maxLength(255),
                                    ]),
                                
                                Section::make('Version Information')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('app_version')
                                                    ->label('App Version')
                                                    ->maxLength(255),
                                                DateTimePicker::make('last_updated_at')
                                                    ->label('Last Updated At')
                                                    ->disabled(),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('company_email')
                    ->label('Company Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency')
                    ->label('Currency')
                    ->sortable(),
                Tables\Columns\TextColumn::make('default_language')
                    ->label('Default Language')
                    ->sortable(),
                Tables\Columns\IconColumn::make('maintenance_mode')
                    ->label('Maintenance Mode')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('maintenance_mode')
                    ->label('Maintenance Mode'),
                Tables\Filters\SelectFilter::make('currency')
                    ->options([
                        'EUR' => 'Euro',
                        'USD' => 'US Dollar',
                        'GBP' => 'British Pound',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProjectSettings::route('/'),
            'create' => Pages\CreateProjectSetting::route('/create'),
            'edit' => Pages\EditProjectSetting::route('/{record}/edit'),
        ];
    }
}
