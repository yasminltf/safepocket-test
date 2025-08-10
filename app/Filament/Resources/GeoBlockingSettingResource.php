<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GeoBlockingSettingResource\Pages;
use App\Models\GeoBlockingSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Notifications\Notification;

class GeoBlockingSettingResource extends Resource
{
    protected static ?string $model = GeoBlockingSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Geo Blocking';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Geo Blocking Configuration')
                    ->description('Configure country and IP-based access restrictions')
                    ->schema([
                        Toggle::make('geo_blocking_enabled')
                            ->label('Enable Geo Blocking')
                            ->helperText('When enabled, only users from whitelisted countries and IPs can access the application.')
                            ->default(false)
                            ->live(),

                        Select::make('allowed_countries')
                            ->label('Allowed Countries')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options([
                                'US' => 'United States',
                                'CA' => 'Canada',
                                'GB' => 'United Kingdom',
                                'DE' => 'Germany',
                                'FR' => 'France',
                                'IT' => 'Italy',
                                'ES' => 'Spain',
                                'NL' => 'Netherlands',
                                'BE' => 'Belgium',
                                'AT' => 'Austria',
                                'CH' => 'Switzerland',
                                'SE' => 'Sweden',
                                'NO' => 'Norway',
                                'DK' => 'Denmark',
                                'FI' => 'Finland',
                                'PL' => 'Poland',
                                'CZ' => 'Czech Republic',
                                'HU' => 'Hungary',
                                'RO' => 'Romania',
                                'BG' => 'Bulgaria',
                                'HR' => 'Croatia',
                                'SI' => 'Slovenia',
                                'SK' => 'Slovakia',
                                'LT' => 'Lithuania',
                                'LV' => 'Latvia',
                                'EE' => 'Estonia',
                                'IE' => 'Ireland',
                                'PT' => 'Portugal',
                                'GR' => 'Greece',
                                'CY' => 'Cyprus',
                                'MT' => 'Malta',
                                'LU' => 'Luxembourg',
                                'AU' => 'Australia',
                                'NZ' => 'New Zealand',
                                'JP' => 'Japan',
                                'KR' => 'South Korea',
                                'SG' => 'Singapore',
                                'HK' => 'Hong Kong',
                                'TW' => 'Taiwan',
                                'IL' => 'Israel',
                                'AE' => 'United Arab Emirates',
                                'SA' => 'Saudi Arabia',
                                'QA' => 'Qatar',
                                'KW' => 'Kuwait',
                                'BH' => 'Bahrain',
                                'OM' => 'Oman',
                                'JO' => 'Jordan',
                                'LB' => 'Lebanon',
                                'EG' => 'Egypt',
                                'MA' => 'Morocco',
                                'TN' => 'Tunisia',
                                'DZ' => 'Algeria',
                                'ZA' => 'South Africa',
                                'NG' => 'Nigeria',
                                'KE' => 'Kenya',
                                'GH' => 'Ghana',
                                'ET' => 'Ethiopia',
                                'UG' => 'Uganda',
                                'TZ' => 'Tanzania',
                                'ZM' => 'Zambia',
                                'ZW' => 'Zimbabwe',
                                'BW' => 'Botswana',
                                'NA' => 'Namibia',
                                'MZ' => 'Mozambique',
                                'MG' => 'Madagascar',
                                'MU' => 'Mauritius',
                                'SC' => 'Seychelles',
                                'BR' => 'Brazil',
                                'AR' => 'Argentina',
                                'CL' => 'Chile',
                                'CO' => 'Colombia',
                                'PE' => 'Peru',
                                'MX' => 'Mexico',
                                'UY' => 'Uruguay',
                                'PY' => 'Paraguay',
                                'BO' => 'Bolivia',
                                'EC' => 'Ecuador',
                                'VE' => 'Venezuela',
                                'GY' => 'Guyana',
                                'SR' => 'Suriname',
                                'GF' => 'French Guiana',
                                'FK' => 'Falkland Islands',
                                'IN' => 'India',
                                'CN' => 'China',
                                'TH' => 'Thailand',
                                'VN' => 'Vietnam',
                                'MY' => 'Malaysia',
                                'ID' => 'Indonesia',
                                'PH' => 'Philippines',
                                'BD' => 'Bangladesh',
                                'PK' => 'Pakistan',
                                'LK' => 'Sri Lanka',
                                'NP' => 'Nepal',
                                'BT' => 'Bhutan',
                                'MM' => 'Myanmar',
                                'LA' => 'Laos',
                                'KH' => 'Cambodia',
                                'MN' => 'Mongolia',
                                'KZ' => 'Kazakhstan',
                                'UZ' => 'Uzbekistan',
                                'KG' => 'Kyrgyzstan',
                                'TJ' => 'Tajikistan',
                                'TM' => 'Turkmenistan',
                                'AF' => 'Afghanistan',
                                'IR' => 'Iran',
                                'IQ' => 'Iraq',
                                'SY' => 'Syria',
                                'TR' => 'Turkey',
                                'GE' => 'Georgia',
                                'AM' => 'Armenia',
                                'AZ' => 'Azerbaijan',
                                'RU' => 'Russia',
                                'BY' => 'Belarus',
                                'UA' => 'Ukraine',
                                'MD' => 'Moldova',
                                'RS' => 'Serbia',
                                'ME' => 'Montenegro',
                                'BA' => 'Bosnia and Herzegovina',
                                'MK' => 'North Macedonia',
                                'AL' => 'Albania',
                                'XK' => 'Kosovo',
                                'IS' => 'Iceland',
                                'FO' => 'Faroe Islands',
                                'GL' => 'Greenland',
                                'AD' => 'Andorra',
                                'MC' => 'Monaco',
                                'LI' => 'Liechtenstein',
                                'SM' => 'San Marino',
                                'VA' => 'Vatican City',
                                'MT' => 'Malta',
                                'GI' => 'Gibraltar',
                                'IM' => 'Isle of Man',
                                'JE' => 'Jersey',
                                'GG' => 'Guernsey',
                                'AX' => 'Åland Islands',
                                'SJ' => 'Svalbard and Jan Mayen',
                                'BV' => 'Bouvet Island',
                                'TF' => 'French Southern Territories',
                                'HM' => 'Heard and McDonald Islands',
                                'AQ' => 'Antarctica',
                                'GS' => 'South Georgia and South Sandwich Islands',
                                'IO' => 'British Indian Ocean Territory',
                                'CC' => 'Cocos (Keeling) Islands',
                                'CX' => 'Christmas Island',
                                'NF' => 'Norfolk Island',
                                'PN' => 'Pitcairn',
                                'TK' => 'Tokelau',
                                'NU' => 'Niue',
                                'CK' => 'Cook Islands',
                                'WS' => 'Samoa',
                                'TO' => 'Tonga',
                                'FJ' => 'Fiji',
                                'VU' => 'Vanuatu',
                                'NC' => 'New Caledonia',
                                'PF' => 'French Polynesia',
                                'WF' => 'Wallis and Futuna',
                                'AS' => 'American Samoa',
                                'GU' => 'Guam',
                                'MP' => 'Northern Mariana Islands',
                                'PW' => 'Palau',
                                'FM' => 'Micronesia',
                                'MH' => 'Marshall Islands',
                                'KI' => 'Kiribati',
                                'TV' => 'Tuvalu',
                                'NR' => 'Nauru',
                                'SB' => 'Solomon Islands',
                                'PG' => 'Papua New Guinea',
                                'TL' => 'Timor-Leste',
                                'BN' => 'Brunei',
                                'MV' => 'Maldives',
                                'YE' => 'Yemen',
                                'SO' => 'Somalia',
                                'DJ' => 'Djibouti',
                                'ER' => 'Eritrea',
                                'SD' => 'Sudan',
                                'SS' => 'South Sudan',
                                'CF' => 'Central African Republic',
                                'TD' => 'Chad',
                                'CM' => 'Cameroon',
                                'GQ' => 'Equatorial Guinea',
                                'GA' => 'Gabon',
                                'CG' => 'Republic of the Congo',
                                'CD' => 'Democratic Republic of the Congo',
                                'AO' => 'Angola',
                                'ST' => 'São Tomé and Príncipe',
                                'GW' => 'Guinea-Bissau',
                                'GN' => 'Guinea',
                                'SL' => 'Sierra Leone',
                                'LR' => 'Liberia',
                                'CI' => 'Ivory Coast',
                                'BF' => 'Burkina Faso',
                                'ML' => 'Mali',
                                'NE' => 'Niger',
                                'TD' => 'Chad',
                                'LY' => 'Libya',
                                'TN' => 'Tunisia',
                                'DZ' => 'Algeria',
                                'MA' => 'Morocco',
                                'EH' => 'Western Sahara',
                                'MR' => 'Mauritania',
                                'SN' => 'Senegal',
                                'GM' => 'Gambia',
                                'CV' => 'Cape Verde',
                                'GW' => 'Guinea-Bissau',
                                'GN' => 'Guinea',
                                'SL' => 'Sierra Leone',
                                'LR' => 'Liberia',
                                'CI' => 'Ivory Coast',
                                'BF' => 'Burkina Faso',
                                'ML' => 'Mali',
                                'NE' => 'Niger',
                                'TD' => 'Chad',
                                'LY' => 'Libya',
                                'TN' => 'Tunisia',
                                'DZ' => 'Algeria',
                                'MA' => 'Morocco',
                                'EH' => 'Western Sahara',
                                'MR' => 'Mauritania',
                                'SN' => 'Senegal',
                                'GM' => 'Gambia',
                                'CV' => 'Cape Verde',
                            ])
                            ->helperText('Select countries that are allowed to access the application. Leave empty to allow all countries when geo-blocking is enabled.')
                            ->visible(fn (Get $get): bool => $get('geo_blocking_enabled')),

                        TagsInput::make('allowed_ips')
                            ->label('Allowed IP Addresses')
                            ->helperText('Enter IP addresses, ranges (CIDR notation), or wildcards (e.g., 192.168.*.*). One per line.')
                            ->placeholder('192.168.1.1, 10.0.0.0/24, 172.16.*.*')
                            ->visible(fn (Get $get): bool => $get('geo_blocking_enabled')),

                        Textarea::make('blocked_message')
                            ->label('Blocked Access Message')
                            ->helperText('Custom message to display when access is blocked.')
                            ->placeholder('Access to this application is not available in your region.')
                            ->rows(3)
                            ->maxLength(500)
                            ->visible(fn (Get $get): bool => $get('geo_blocking_enabled')),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('geo_blocking_enabled')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Configure'),
            ])
            ->bulkActions([
                //
            ])
            ->paginated(false); // Disable pagination since we only have one record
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
            'index' => Pages\ListGeoBlockingSettings::route('/'),
            'edit' => Pages\EditGeoBlockingSetting::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
