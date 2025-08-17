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
                            ->formatStateUsing(function ($state, $record) {
                                if (!$state || empty($state)) {
                                    return 'No files attached';
                                }
                                
                                $files = json_decode($state, true);
                                if (!$files || !is_array($files)) {
                                    return 'No files attached';
                                }
                                
                                $fileLinks = [];
                                foreach ($files as $file) {
                                    if (isset($file['path'])) {
                                        $fileName = basename($file['path']);
                                        $fileUrl = '/admin/transaction-files/' . urlencode($fileName);
                                        $fileLinks[] = "<a href='{$fileUrl}' target='_blank' class='text-blue-600 hover:text-blue-800 underline'>{$fileName}</a>";
                                    }
                                }
                                
                                return empty($fileLinks) ? 'No files attached' : implode('<br>', $fileLinks);
                            })
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Financial Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('product.price')
                                    ->label('Product Price')
                                    ->money('EUR')
                                    ->color('success')
                                    ->weight(FontWeight::Bold),
                                
                                Infolists\Components\TextEntry::make('shipping_cost')
                                    ->label('Shipping Cost')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->shippingCompany && !$record->deliveryDetails?->shippingCompany) {
                                            return 'No shipping company selected';
                                        }
                                        
                                        $shippingCompany = $record->shippingCompany ?? $record->deliveryDetails?->shippingCompany;
                                        return $shippingCompany ? '€' . number_format($shippingCompany->price, 2) : 'Not set';
                                    })
                                    ->color('info'),
                                
                                Infolists\Components\TextEntry::make('shipping_cost_on')
                                    ->label('Shipping Paid By')
                                    ->formatStateUsing(function ($state) {
                                        if (!$state) return 'Not specified';
                                        return ucfirst($state);
                                    })
                                    ->color('warning'),
                                
                                Infolists\Components\TextEntry::make('buyer_discount_percent')
                                    ->label('Buyer Discount')
                                    ->formatStateUsing(function ($state) {
                                        if (!$state || $state == 0) return 'No discount';
                                        return $state . '%';
                                    })
                                    ->color(function ($state) {
                                        return $state && $state > 0 ? 'success' : 'gray';
                                    }),
                            ]),
                        
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_commission')
                                    ->label('Buyer Commission')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate buyer commission using the service
                                        $buyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate);
                                        
                                        // Apply buyer discount if exists
                                        if ($record->buyer_discount_percent > 0) {
                                            $discount = $buyerCommission * ($record->buyer_discount_percent / 100);
                                            $buyerCommission = $buyerCommission - $discount;
                                        }
                                        
                                        return '€' . number_format($buyerCommission, 2);
                                    })
                                    ->color('danger'),
                                
                                Infolists\Components\TextEntry::make('seller_commission')
                                    ->label('Seller Commission')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate seller commission using the service
                                        $sellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate);
                                        
                                        // Apply seller discount if exists
                                        if ($record->seller_discount_percent > 0) {
                                            $discount = $sellerCommission * ($record->seller_discount_percent / 100);
                                            $sellerCommission = $sellerCommission - $discount;
                                        }
                                        
                                        return '€' . number_format($sellerCommission, 2);
                                    })
                                    ->color('danger'),
                                
                                Infolists\Components\TextEntry::make('buyer_total')
                                    ->label('Buyer Total Payment')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $productPrice = (float) $record->product->price;
                                        $shippingCompany = $record->shippingCompany ?? $record->deliveryDetails?->shippingCompany;
                                        $shippingCost = $shippingCompany ? (float) $shippingCompany->price : 0;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate buyer commission
                                        $buyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($productPrice, $transactionDate);
                                        if ($record->buyer_discount_percent > 0) {
                                            $discount = $buyerCommission * ($record->buyer_discount_percent / 100);
                                            $buyerCommission = $buyerCommission - $discount;
                                        }
                                        
                                        $total = $productPrice + $buyerCommission;
                                        
                                        // Add shipping if buyer pays
                                        if ($record->shipping_cost_on === 'buyer') {
                                            $total += $shippingCost;
                                        }
                                        
                                        return '€' . number_format($total, 2);
                                    })
                                    ->color('success')
                                    ->weight(FontWeight::Bold),
                                
                                Infolists\Components\TextEntry::make('seller_payout')
                                    ->label('Seller Receives')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $productPrice = (float) $record->product->price;
                                        $shippingCompany = $record->shippingCompany ?? $record->deliveryDetails?->shippingCompany;
                                        $shippingCost = $shippingCompany ? (float) $shippingCompany->price : 0;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate seller commission
                                        $sellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($productPrice, $transactionDate);
                                        if ($record->seller_discount_percent > 0) {
                                            $discount = $sellerCommission * ($record->seller_discount_percent / 100);
                                            $sellerCommission = $sellerCommission - $discount;
                                        }
                                        
                                        $sellerReceives = $productPrice - $sellerCommission;
                                        
                                        // Add shipping cost if buyer paid for shipping
                                        if ($record->shipping_cost_on === 'buyer') {
                                            $sellerReceives += $shippingCost;
                                        }
                                        
                                        return '€' . number_format($sellerReceives, 2);
                                    })
                                    ->color('success')
                                    ->weight(FontWeight::Bold),
                            ]),
                        
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('platform_fee_rate')
                                    ->label('Platform Fee Rate')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        $rate = \App\Models\CommissionConfig::getPlatformFeeRateForDate($amount, $transactionDate);
                                        return number_format($rate * 100, 2) . '%';
                                    })
                                    ->color('info'),
                                
                                Infolists\Components\TextEntry::make('fee_paid_by')
                                    ->label('Fee Paid By')
                                    ->getStateUsing(function ($record) {
                                        $transactionDate = $record->created_at;
                                        $feePaidBy = \App\Models\FeeDeductionConfig::getFeePaidByForDate($transactionDate);
                                        return ucfirst($feePaidBy);
                                    })
                                    ->color('warning'),
                            ]),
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