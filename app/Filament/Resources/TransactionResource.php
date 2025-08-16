<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\ActionGroup;
use Exception;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'Transaction Management';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Transaction Details')
                    ->schema([
                        Forms\Components\Select::make('buyer_id')
                            ->relationship('buyer', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('seller_id')
                            ->relationship('seller', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('created_by_user_id')
                            ->label('Created By')
                            ->relationship('creator', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('type')
                            ->options([
                                'buy' => 'Buy',
                                'sell' => 'Sell',
                            ])
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->options([
                                0 => 'Pending',
                                1 => 'Waiting Confirmation',
                                2 => 'Accepted',
                                3 => 'Rejected',
                                4 => 'Cancelled',
                                5 => 'Completed',
                                6 => 'Shipped',
                                7 => 'Delivered',
                                8 => 'Expired',
                                9 => 'Dispute',
                                10 => 'Refunded',
                                11 => 'Cancelled by Seller',
                                12 => 'Cancelled by Buyer',
                                13 => 'Cancelled by Admin',
                                14 => 'Cancelled by System',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('buyer_discount_percent')
                            ->label('Buyer Discount %')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('%')
                            ->default(0),

                        Forms\Components\TextInput::make('seller_discount_percent')
                            ->label('Seller Discount %')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('%')
                            ->default(0),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Product Information')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Forms\Components\Section::make('Shipping & Delivery')
                    ->schema([
                        Forms\Components\Textarea::make('delivery_address')
                            ->rows(3),
                        
                        Forms\Components\Select::make('shipping_company_id')
                            ->relationship('shippingCompany', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('shipping_cost_on')
                            ->options([
                                'buyer' => 'Buyer',
                                'seller' => 'Seller',
                            ]),

                        Forms\Components\TextInput::make('shipping_time')
                            ->numeric()
                            ->suffix('hours'),

                        Forms\Components\TextInput::make('tracking_number')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Deadlines')
                    ->schema([
                        Forms\Components\DateTimePicker::make('offer_deadline'),
                        Forms\Components\DateTimePicker::make('confirmation_deadline'),
                        Forms\Components\DateTimePicker::make('payment_deadline'),
                        Forms\Components\DateTimePicker::make('buyer_confirmed_at'),
                        Forms\Components\DateTimePicker::make('seller_confirmed_at'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('product.title')
                    ->label('Product')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('product.price')
                    ->label('Price')
                    ->money('EUR')
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('success'),

                Tables\Columns\TextColumn::make('buyer.name')
                    ->label('Buyer')
                    ->getStateUsing(fn($record) => $record->buyer?->name())
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('seller.name')
                    ->label('Seller')
                    ->getStateUsing(fn($record) => $record->seller?->name())
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'buy' => 'success',
                        'sell' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        0 => 'Pending',
                        1 => 'Waiting Confirmation',
                        2 => 'Accepted',
                        3 => 'Rejected',
                        4 => 'Cancelled',
                        5 => 'Completed',
                        6 => 'Shipped',
                        7 => 'Delivered',
                        8 => 'Expired',
                        9 => 'Dispute',
                        10 => 'Refunded',
                        11 => 'Cancelled by Seller',
                        12 => 'Cancelled by Buyer',
                        13 => 'Cancelled by Admin',
                        14 => 'Cancelled by System',
                        default => 'Unknown',
                    })
                    ->color(fn ($state) => match ($state) {
                        0 => 'gray', // Pending
                        1 => 'warning', // Waiting Confirmation
                        2 => 'success', // Accepted
                        3 => 'danger', // Rejected
                        4, 11, 12, 13, 14 => 'danger', // All cancellations
                        5 => 'success', // Completed
                        6 => 'info', // Shipped
                        7 => 'success', // Delivered
                        8 => 'danger', // Expired
                        9 => 'warning', // Dispute
                        10 => 'warning', // Refunded
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('buyer_discount_percent')
                    ->label('Buyer Discount %')
                    ->numeric(
                        decimalPlaces: 2,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    )
                    ->suffix('%')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('seller_discount_percent')
                    ->label('Seller Discount %')
                    ->numeric(
                        decimalPlaces: 2,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    )
                    ->suffix('%')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('shippingCompany.name')
                    ->label('Shipping')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('tracking_number')
                    ->label('Tracking')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('payment_deadline')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        0 => 'Pending',
                        1 => 'Waiting Confirmation',
                        2 => 'Accepted',
                        3 => 'Rejected',
                        4 => 'Cancelled',
                        5 => 'Completed',
                        6 => 'Shipped',
                        7 => 'Delivered',
                        8 => 'Expired',
                        9 => 'Dispute',
                        10 => 'Refunded',
                        11 => 'Cancelled by Seller',
                        12 => 'Cancelled by Buyer',
                        13 => 'Cancelled by Admin',
                        14 => 'Cancelled by System',
                    ]),

                SelectFilter::make('type')
                    ->options([
                        'buy' => 'Buy',
                        'sell' => 'Sell',
                    ]),

                SelectFilter::make('buyer_id')
                    ->label('Buyer')
                    ->relationship('buyer', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('seller_id')
                    ->label('Seller')
                    ->relationship('seller', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('shipping_company_id')
                    ->label('Shipping Company')
                    ->relationship('shippingCompany', 'name')
                    ->preload(),

                Filter::make('has_tracking')
                    ->label('Has Tracking Number')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('tracking_number')),

                Filter::make('overdue_payment')
                    ->label('Overdue Payment')
                    ->query(fn (Builder $query): Builder => $query->where('payment_deadline', '<', now())->where('status', '!=', 'successful')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Transaction Overview')
                    ->schema([
                        Infolists\Components\Split::make([
                            Infolists\Components\Grid::make(2)
                                ->schema([
                                    Infolists\Components\Group::make([
                                        Infolists\Components\TextEntry::make('id')
                                            ->label('Transaction ID')
                                            ->weight(FontWeight::Bold),
                                        Infolists\Components\TextEntry::make('type')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'public' => 'success',
                                                'private' => 'warning',
                                                default => 'gray',
                                            }),
                                        Infolists\Components\TextEntry::make('status')
                                            ->badge()
                                            ->formatStateUsing(fn ($state) => match ($state) {
                                                0 => 'Pending',
                                                1 => 'Waiting Confirmation',
                                                2 => 'Accepted',
                                                3 => 'Rejected',
                                                4 => 'Cancelled',
                                                5 => 'Completed',
                                                6 => 'Shipped',
                                                7 => 'Delivered',
                                                8 => 'Expired',
                                                9 => 'Dispute',
                                                10 => 'Refunded',
                                                11 => 'Cancelled by Seller',
                                                12 => 'Cancelled by Buyer',
                                                13 => 'Cancelled by Admin',
                                                14 => 'Cancelled by System',
                                                default => 'Unknown',
                                            })
                                            ->color(fn ($state) => match ($state) {
                                                0 => 'gray',
                                                1 => 'warning',
                                                2 => 'success',
                                                3 => 'danger',
                                                4, 11, 12, 13, 14 => 'danger',
                                                5 => 'success',
                                                6 => 'info',
                                                7 => 'success',
                                                8 => 'danger',
                                                9 => 'warning',
                                                10 => 'warning',
                                                default => 'gray',
                                            }),
                                        Infolists\Components\TextEntry::make('created_at')
                                            ->dateTime(),
                                        Infolists\Components\TextEntry::make('payment_completed_at')
                                            ->label('Payment Completed')
                                            ->dateTime()
                                            ->color('success'),
                                    ]),
                                    Infolists\Components\Group::make([
                                        Infolists\Components\TextEntry::make('product.title')
                                            ->label('Product'),
                                        Infolists\Components\TextEntry::make('product.price')
                                            ->label('Price')
                                            ->money('EUR')
                                            ->color('success')
                                            ->weight(FontWeight::Bold),
                                        Infolists\Components\TextEntry::make('product.condition')
                                            ->label('Condition'),
                                        Infolists\Components\TextEntry::make('product.category.name')
                                            ->label('Category'),
                                        Infolists\Components\TextEntry::make('product.link')
                                            ->label('Product Link')
                                            ->url(fn ($state) => $state)
                                            ->openUrlInNewTab(),
                                    ]),
                                ]),
                        ]),
                    ]),

                Infolists\Components\Section::make('Participants')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer.name')
                                    ->label('Buyer')
                                    ->getStateUsing(fn($record) => $record->buyer?->name()),
                                Infolists\Components\TextEntry::make('seller.name')
                                    ->label('Seller')
                                    ->getStateUsing(fn($record) => $record->seller?->name()),
                                Infolists\Components\TextEntry::make('creator.name')
                                    ->label('Created By')
                                    ->getStateUsing(fn($record) => $record->creator?->name()),
                            ]),
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_discount_percent')
                                    ->label('Buyer Discount %')
                                    ->suffix('%')
                                    ->color('info'),
                                Infolists\Components\TextEntry::make('seller_discount_percent')
                                    ->label('Seller Discount %')
                                    ->suffix('%')
                                    ->color('info'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Shipping Details')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('shippingCompany.name')
                                    ->label('Shipping Company'),
                                Infolists\Components\TextEntry::make('shipping_cost_on')
                                    ->label('Shipping Cost Paid By')
                                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                                Infolists\Components\TextEntry::make('shipping_time')
                                    ->label('Shipping Time')
                                    ->suffix(' hours'),
                                Infolists\Components\TextEntry::make('tracking_number')
                                    ->label('Tracking Number')
                                    ->copyable(),
                            ]),
                        Infolists\Components\TextEntry::make('delivery_address')
                            ->label('Delivery Address')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Shipping Record')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('shipping.tracking_code')
                                    ->label('Tracking Code')
                                    ->copyable(),
                                Infolists\Components\TextEntry::make('shipping.website')
                                    ->label('Shipping Website')
                                    ->url(fn ($state) => $state)
                                    ->openUrlInNewTab(),
                                Infolists\Components\TextEntry::make('shipping.shipped_at')
                                    ->label('Shipped At')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('shipping.delivered_at')
                                    ->label('Delivered At')
                                    ->dateTime(),
                            ]),
                        Infolists\Components\TextEntry::make('shipping.description')
                            ->label('Shipping Description')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Files & Documents')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('shipping.receipt_path')
                                    ->label('Shipping Receipt')
                                    ->url(fn ($state) => $state ? '/admin/shipping-receipts/' . urlencode($state) : null)
                                    ->openUrlInNewTab()
                                    ->formatStateUsing(fn ($state) => $state ? 'View Receipt' : 'No receipt'),
                                Infolists\Components\TextEntry::make('shipping.delivery_image_path')
                                    ->label('Delivery Image')
                                    ->url(fn ($state) => $state ? '/admin/transaction-files/' . urlencode(basename($state)) : null)
                                    ->openUrlInNewTab()
                                    ->formatStateUsing(fn ($state) => $state ? 'View Image' : 'No image'),
                            ]),
                        // Transaction Files Section
                        Infolists\Components\TextEntry::make('product.description')
                            ->label('Transaction Description')
                            ->formatStateUsing(function ($state) {
                                if (!$state) {
                                    return 'No description';
                                }
                                
                                // Remove the Files: [...] part from the description
                                $descriptionWithoutFiles = preg_replace('/\s*Files:\s*\[.*\]\s*$/', '', $state);
                                return $descriptionWithoutFiles ?: 'No description';
                            }),
                        Infolists\Components\TextEntry::make('transaction_files')
                            ->label('Transaction Files')
                            ->html()
                            ->getStateUsing(function ($record) {
                                if (!$record->product || !$record->product->description) {
                                    return '<span class="text-gray-500">No files attached</span>';
                                }
                                
                                $description = $record->product->description;
                                $filesMatch = preg_match('/Files: (\[.*\])/', $description, $matches);
                                
                                if (!$filesMatch) {
                                    return '<span class="text-gray-500">No files attached</span>';
                                }
                                
                                try {
                                    $files = json_decode($matches[1], true);
                                    if (empty($files)) {
                                        return '<span class="text-gray-500">No files attached</span>';
                                    }
                                    
                                    $html = '<div class="space-y-3">';
                                    foreach ($files as $file) {
                                        $fileName = basename($file['path']);
                                        $isImage = str_starts_with($file['mime_type'] ?? '', 'image/');
                                        
                                        if ($isImage) {
                                            // For images, show thumbnail with preview and download
                                            $previewUrl = '/admin/transaction-files/' . urlencode($fileName);
                                            $downloadUrl = '/admin/transaction-files/' . urlencode($fileName) . '?download=1';
                                            
                                            $html .= '<div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border">';
                                            $html .= '<div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-200">';
                                            $html .= '<img src="' . $previewUrl . '" alt="' . htmlspecialchars($file['name']) . '" class="w-full h-full object-cover" />';
                                            $html .= '</div>';
                                            $html .= '<div class="flex-1">';
                                            $html .= '<div class="font-medium text-gray-900">' . htmlspecialchars($file['name']) . '</div>';
                                            $html .= '<div class="text-sm text-gray-500">' . number_format($file['size'] / 1024, 1) . ' KB</div>';
                                            $html .= '</div>';
                                            $html .= '<div class="flex gap-2">';
                                            $html .= '<a href="' . $previewUrl . '" target="_blank" class="px-3 py-2 text-sm bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors">Preview</a>';
                                            $html .= '<a href="' . $downloadUrl . '" class="px-3 py-2 text-sm bg-green-500 text-white rounded hover:bg-green-600 transition-colors">Download</a>';
                                            $html .= '</div>';
                                            $html .= '</div>';
                                        } else {
                                            // For other files, show download only
                                            $downloadUrl = '/admin/transaction-files/' . urlencode($fileName) . '?download=1';
                                            
                                            $html .= '<div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border">';
                                            $html .= '<div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">';
                                            $html .= '<svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>';
                                            $html .= '</div>';
                                            $html .= '<div class="flex-1">';
                                            $html .= '<div class="font-medium text-gray-900">' . htmlspecialchars($file['name']) . '</div>';
                                            $html .= '<div class="text-sm text-gray-500">' . number_format($file['size'] / 1024, 1) . ' KB</div>';
                                            $html .= '</div>';
                                            $html .= '<a href="' . $downloadUrl . '" class="px-3 py-2 text-sm bg-green-500 text-white rounded hover:bg-green-600 transition-colors">Download</a>';
                                            $html .= '</div>';
                                        }
                                    }
                                    $html .= '</div>';
                                    
                                    return $html;
                                } catch (Exception $e) {
                                    return '<span class="text-red-500">Error parsing files</span>';
                                }
                            })
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Timeline & Deadlines')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('offer_deadline')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('payment_deadline')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('confirmation_deadline')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('buyer_confirmed_at')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('seller_confirmed_at')
                                    ->dateTime(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('User Feedback')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('feedbacks_count')
                                    ->label('Total Reviews')
                                    ->getStateUsing(fn($record) => $record->feedbacks()->count()),
                                Infolists\Components\TextEntry::make('buyer_feedback_count')
                                    ->label('Buyer Reviews')
                                    ->getStateUsing(fn($record) => $record->feedbacks()->where('reviewer_id', $record->buyer_id)->count()),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),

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
            \App\Filament\Resources\TransactionResource\RelationManagers\UserFeedbackRelationManager::class,
            \App\Filament\Resources\TransactionResource\RelationManagers\TransactionHistoryRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'view' => Pages\ViewTransaction::route('/{record}'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
} 