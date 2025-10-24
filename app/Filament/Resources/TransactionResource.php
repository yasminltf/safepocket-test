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

                        Forms\Components\Select::make('transaction_type')
                            ->label('Transaction Type')
                            ->options([
                                'product' => 'Product',
                                'service' => 'Service',
                            ])
                            ->required()
                            ->default('product'),

                        Forms\Components\Select::make('status')
                            ->options(function (Forms\Get $get) {
                                $transactionType = $get('transaction_type');
                                
                                if ($transactionType === 'service') {
                                    return [
                                        0 => 'Pending',
                                        1 => 'Waiting Confirmation',
                                        2 => 'Accepted',
                                        3 => 'In Progress',
                                        4 => 'Service Completed',
                                        5 => 'Successful',
                                        6 => 'Rejected',
                                        7 => 'Cancelled',
                                        8 => 'Expired',
                                        9 => 'Dispute',
                                        10 => 'Refunded',
                                        11 => 'Cancelled by Client',
                                        12 => 'Cancelled by Provider',
                                        13 => 'Cancelled by Admin',
                                        14 => 'Cancelled by System',
                                        15 => 'Reported',
                                    ];
                                } else {
                                    return [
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
                                        15 => 'Reported',
                                    ];
                                }
                            })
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

                        Forms\Components\Select::make('shipping_package_size_id')
                            ->relationship('shippingPackageSize', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('parcel_machine_id')
                            ->relationship('parcelMachine', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('buyer_country_id')
                            ->relationship('buyerCountry', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('manual_shipping_cost')
                            ->label('Manual Shipping Cost')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01),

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

                Tables\Columns\TextColumn::make('transaction_type')
                    ->label('Transaction Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'product' => 'info',
                        'service' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(function ($state, $record) {
                        $transactionType = $record->transaction_type ?? 'product';
                        
                        if ($transactionType === 'service') {
                            return match ($state) {
                                0 => 'Pending',
                                1 => 'Waiting Confirmation',
                                2 => 'Accepted',
                                3 => 'In Progress',
                                4 => 'Service Completed',
                                5 => 'Successful',
                                6 => 'Rejected',
                                7 => 'Cancelled',
                                8 => 'Expired',
                                9 => 'Dispute',
                                10 => 'Refunded',
                                11 => 'Cancelled by Client',
                                12 => 'Cancelled by Provider',
                                13 => 'Cancelled by Admin',
                                14 => 'Cancelled by System',
                                15 => 'Reported',
                                default => 'Unknown',
                            };
                        } else {
                            return match ($state) {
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
                                15 => 'Reported',
                                default => 'Unknown',
                            };
                        }
                    })
                    ->color(function ($state, $record) {
                        $transactionType = $record->transaction_type ?? 'product';
                        
                        if ($transactionType === 'service') {
                            return match ($state) {
                                0 => 'gray', // Pending
                                1 => 'warning', // Waiting Confirmation
                                2 => 'success', // Accepted
                                3 => 'info', // In Progress
                                4 => 'warning', // Service Completed
                                5 => 'success', // Successful
                                6 => 'danger', // Rejected
                                7, 11, 12, 13, 14 => 'danger', // All cancellations
                                8 => 'danger', // Expired
                                9 => 'warning', // Dispute
                                10 => 'warning', // Refunded
                                15 => 'danger', // Reported
                                default => 'gray',
                            };
                        } else {
                            return match ($state) {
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
                                15 => 'danger', // Reported
                                default => 'gray',
                            };
                        }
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

                Tables\Columns\TextColumn::make('discount_applied')
                    ->label('Discount Applied')
                    ->getStateUsing(function ($record) {
                        if (!$record->buyer && !$record->seller) return 'N/A';
                        
                        $hasDiscount = false;
                        $discountInfo = [];
                        
                        // Check buyer discount
                        if ($record->buyer) {
                            try {
                                $buyerDiscount = \App\Services\CommissionService::getBestAvailableDiscountForUser($record->buyer, $record);
                                if ($buyerDiscount['type'] !== 'none') {
                                    $hasDiscount = true;
                                    $discountInfo[] = "Buyer: {$buyerDiscount['percentage']}%";
                                }
                            } catch (\Exception $e) {
                                // Ignore errors
                            }
                        }
                        
                        // Check seller discount
                        if ($record->seller) {
                            try {
                                $sellerDiscount = \App\Services\CommissionService::getBestAvailableDiscountForUser($record->seller, $record);
                                if ($sellerDiscount['type'] !== 'none') {
                                    $hasDiscount = true;
                                    $discountInfo[] = "Seller: {$sellerDiscount['percentage']}%";
                                }
                            } catch (\Exception $e) {
                                // Ignore errors
                            }
                        }
                        
                        if (!$hasDiscount) {
                            return 'None';
                        }
                        
                        return implode(', ', $discountInfo);
                    })
                    ->badge()
                    ->color(fn (string $state): string => $state === 'None' ? 'gray' : 'success')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('total_discount_amount')
                    ->label('Total Discount Amount')
                    ->getStateUsing(function ($record) {
                        $totalDiscount = $record->getTotalDiscountAmount();
                        if ($totalDiscount <= 0) {
                            return '€0.00';
                        }
                        return '€' . number_format($totalDiscount, 2);
                    })
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('total_savings')
                    ->label('Total Savings')
                    ->getStateUsing(function ($record) {
                        if (!$record->product) return '€0.00';
                        
                        $amount = (float) $record->product->price;
                        $transactionDate = $record->created_at;
                        
                        $totalSavings = 0;
                        
                        // Calculate buyer savings
                        if ($record->buyer) {
                            $originalBuyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate);
                            $discountedBuyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate, $record->buyer);
                            $totalSavings += ($originalBuyerCommission - $discountedBuyerCommission);
                        }
                        
                        // Calculate seller savings
                        if ($record->seller) {
                            $originalSellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate);
                            $discountedSellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate, $record->seller);
                            $totalSavings += ($originalSellerCommission - $discountedSellerCommission);
                        }
                        
                        if ($totalSavings <= 0) {
                            return '€0.00';
                        }
                        
                        return '€' . number_format($totalSavings, 2);
                    })
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('shippingCompany.name')
                    ->label('Shipping')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('parcelMachine.name')
                    ->label('Parcel Machine')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('buyerCountry.name')
                    ->label('Buyer Country')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('manual_shipping_cost')
                    ->label('Manual Shipping Cost')
                    ->money('EUR')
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
                SelectFilter::make('transaction_type')
                    ->label('Transaction Type')
                    ->options([
                        'product' => 'Product',
                        'service' => 'Service',
                    ]),

                SelectFilter::make('status')
                    ->options(function () {
                        // Get all unique transaction types to determine which status options to show
                        $productStatuses = [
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
                            15 => 'Reported',
                        ];

                        $serviceStatuses = [
                            0 => 'Pending',
                            1 => 'Waiting Confirmation',
                            2 => 'Accepted',
                            3 => 'In Progress',
                            4 => 'Service Completed',
                            5 => 'Successful',
                            6 => 'Rejected',
                            7 => 'Cancelled',
                            8 => 'Expired',
                            9 => 'Dispute',
                            10 => 'Refunded',
                            11 => 'Cancelled by Client',
                            12 => 'Cancelled by Provider',
                            13 => 'Cancelled by Admin',
                            14 => 'Cancelled by System',
                            15 => 'Reported',
                        ];

                        // Return combined unique statuses
                        return array_unique(array_merge($productStatuses, $serviceStatuses), SORT_REGULAR);
                    }),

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

                Filter::make('has_discount')
                    ->label('Has Discount Applied')
                    ->query(function (Builder $query): Builder {
                        return $query->where(function ($q) {
                            $q->where('buyer_discount_percent', '>', 0)
                              ->orWhere('seller_discount_percent', '>', 0);
                        });
                    }),

                Filter::make('no_discount')
                    ->label('No Discount Applied')
                    ->query(function (Builder $query): Builder {
                        return $query->where(function ($q) {
                            $q->where('buyer_discount_percent', '=', 0)
                              ->orWhereNull('buyer_discount_percent');
                        })->where(function ($q) {
                            $q->where('seller_discount_percent', '=', 0)
                              ->orWhereNull('seller_discount_percent');
                        });
                    }),

                Filter::make('high_savings')
                    ->label('High Savings (€10+)')
                    ->query(function (Builder $query): Builder {
                        // This is a complex filter that would need to be implemented differently
                        // For now, we'll filter by transactions with discount percentages
                        return $query->where(function ($q) {
                            $q->where('buyer_discount_percent', '>=', 5)
                              ->orWhere('seller_discount_percent', '>=', 5);
                        });
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('chat')
                    ->label('Open Chat')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('info')
                    ->url(fn ($record) => route('admin.transactions.manage-chat', $record->id))
                    ->openUrlInNewTab(),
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
                                                'buy' => 'success',
                                                'sell' => 'warning',
                                                default => 'gray',
                                            }),
                                        Infolists\Components\TextEntry::make('transaction_type')
                                            ->label('Transaction Type')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'product' => 'info',
                                                'service' => 'warning',
                                                default => 'gray',
                                            }),
                                        Infolists\Components\TextEntry::make('status')
                                            ->badge()
                                            ->formatStateUsing(function ($state, $record) {
                                                $transactionType = $record->transaction_type ?? 'product';
                                                
                                                if ($transactionType === 'service') {
                                                    return match ($state) {
                                                        0 => 'Pending',
                                                        1 => 'Waiting Confirmation',
                                                        2 => 'Accepted',
                                                        3 => 'In Progress',
                                                        4 => 'Service Completed',
                                                        5 => 'Successful',
                                                        6 => 'Rejected',
                                                        7 => 'Cancelled',
                                                        8 => 'Expired',
                                                        9 => 'Dispute',
                                                        10 => 'Refunded',
                                                        11 => 'Cancelled by Client',
                                                        12 => 'Cancelled by Provider',
                                                        13 => 'Cancelled by Admin',
                                                        14 => 'Cancelled by System',
                                                        15 => 'Reported',
                                                        default => 'Unknown',
                                                    };
                                                } else {
                                                    return match ($state) {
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
                                                        15 => 'Reported',
                                                        default => 'Unknown',
                                                    };
                                                }
                                            })
                                            ->color(function ($state, $record) {
                                                $transactionType = $record->transaction_type ?? 'product';
                                                
                                                if ($transactionType === 'service') {
                                                    return match ($state) {
                                                        0 => 'gray', // Pending
                                                        1 => 'warning', // Waiting Confirmation
                                                        2 => 'success', // Accepted
                                                        3 => 'info', // In Progress
                                                        4 => 'warning', // Service Completed
                                                        5 => 'success', // Successful
                                                        6 => 'danger', // Rejected
                                                        7, 11, 12, 13, 14 => 'danger', // All cancellations
                                                        8 => 'danger', // Expired
                                                        9 => 'warning', // Dispute
                                                        10 => 'warning', // Refunded
                                                        15 => 'danger', // Reported
                                                        default => 'gray',
                                                    };
                                                } else {
                                                    return match ($state) {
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
                                                        15 => 'danger', // Reported
                                                        default => 'gray',
                                                    };
                                                }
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
                                    ->label(fn($record) => $record->transaction_type === 'service' ? 'Client' : 'Buyer')
                                    ->getStateUsing(fn($record) => $record->buyer?->name()),
                                Infolists\Components\TextEntry::make('seller.name')
                                    ->label(fn($record) => $record->transaction_type === 'service' ? 'Service Provider' : 'Seller')
                                    ->getStateUsing(fn($record) => $record->seller?->name()),
                                Infolists\Components\TextEntry::make('creator.name')
                                    ->label('Created By')
                                    ->getStateUsing(fn($record) => $record->creator?->name()),
                            ]),
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_discount_percent')
                                    ->label(fn($record) => $record->transaction_type === 'service' ? 'Client Discount %' : 'Buyer Discount %')
                                    ->suffix('%')
                                    ->color('info'),
                                Infolists\Components\TextEntry::make('seller_discount_percent')
                                    ->label(fn($record) => $record->transaction_type === 'service' ? 'Provider Discount %' : 'Seller Discount %')
                                    ->suffix('%')
                                    ->color('info'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Service Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('service_details')
                            ->label('Service Description')
                            ->columnSpanFull(),
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('service_start_date')
                                    ->label('Service Start Date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('service_deadline')
                                    ->label('Service Deadline')
                                    ->date(),
                            ]),
                    ])
                    ->visible(fn ($record) => $record->transaction_type === 'service')
                    ->collapsible(),

                Infolists\Components\Section::make('Shipping Details')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('shippingCompany.name')
                                    ->label('Shipping Company'),
                                Infolists\Components\TextEntry::make('parcelMachine.name')
                                    ->label('Parcel Machine'),
                                Infolists\Components\TextEntry::make('buyerCountry.name')
                                    ->label('Buyer Country'),
                                Infolists\Components\TextEntry::make('manual_shipping_cost')
                                    ->label('Manual Shipping Cost')
                                    ->money('EUR'),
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
                    ->visible(fn ($record) => $record->transaction_type === 'product')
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
                                    ->url(fn ($state) => $state ? '/admin/files/' . urlencode($state) : null)
                                    ->openUrlInNewTab()
                                    ->formatStateUsing(fn ($state) => $state ? 'View Receipt' : 'No receipt'),
                                Infolists\Components\TextEntry::make('shipping.delivery_image_path')
                                    ->label('Delivery Image')
                                    ->url(fn ($state) => $state ? '/admin/files/' . urlencode($state) : null)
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
                                        $filePath = $file['path'];
                                        $fileName = basename($filePath);
                                        $fileUrl = '/admin/files/' . urlencode($filePath);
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
                                        
                                        // Get buyer user to check for discounts
                                        $buyer = $record->buyer;
                                        if (!$buyer) return 'N/A';
                                        
                                        // Calculate buyer commission using the service with discount
                                        $buyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate, $buyer);
                                        
                                        // Get original commission for comparison
                                        $originalCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate);
                                        $discountAmount = $originalCommission - $buyerCommission;
                                        
                                        $displayText = '€' . number_format($buyerCommission, 2);
                                        if ($discountAmount > 0) {
                                            $displayText .= ' (Saved €' . number_format($discountAmount, 2) . ')';
                                        }
                                        
                                        return $displayText;
                                    })
                                    ->color('danger'),
                                
                                Infolists\Components\TextEntry::make('seller_commission')
                                    ->label('Seller Commission')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Get seller user to check for discounts
                                        $seller = $record->seller;
                                        if (!$seller) return 'N/A';
                                        
                                        // Calculate seller commission using the service with discount
                                        $sellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate, $seller);
                                        
                                        // Get original commission for comparison
                                        $originalCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate);
                                        $discountAmount = $originalCommission - $sellerCommission;
                                        
                                        $displayText = '€' . number_format($sellerCommission, 2);
                                        if ($discountAmount > 0) {
                                            $displayText .= ' (Saved €' . number_format($discountAmount, 2) . ')';
                                        }
                                        
                                        return $displayText;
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
                                        
                                        // Get buyer user to check for discounts
                                        $buyer = $record->buyer;
                                        if (!$buyer) return 'N/A';
                                        
                                        // Calculate buyer commission with discount
                                        $buyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($productPrice, $transactionDate, $buyer);
                                        
                                        // Calculate original commission for comparison
                                        $originalCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($productPrice, $transactionDate);
                                        $discountAmount = $originalCommission - $buyerCommission;
                                        
                                        $total = $productPrice + $buyerCommission;
                                        
                                        // Add shipping if buyer pays
                                        if ($record->shipping_cost_on === 'buyer') {
                                            $total += $shippingCost;
                                        }
                                        
                                        $displayText = '€' . number_format($total, 2);
                                        if ($discountAmount > 0) {
                                            $displayText .= ' (Saved €' . number_format($discountAmount, 2) . ' on fees)';
                                        }
                                        
                                        return $displayText;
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
                                        
                                        // Get seller user to check for discounts
                                        $seller = $record->seller;
                                        if (!$seller) return 'N/A';
                                        
                                        // Calculate seller commission with discount
                                        $sellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($productPrice, $transactionDate, $seller);
                                        
                                        // Calculate original commission for comparison
                                        $originalCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($productPrice, $transactionDate);
                                        $discountAmount = $originalCommission - $sellerCommission;
                                        
                                        $sellerReceives = $productPrice - $sellerCommission;
                                        
                                        // Add shipping cost if buyer paid for shipping
                                        if ($record->shipping_cost_on === 'buyer') {
                                            $sellerReceives += $shippingCost;
                                        }
                                        
                                        $displayText = '€' . number_format($sellerReceives, 2);
                                        if ($discountAmount > 0) {
                                            $displayText .= ' (Saved €' . number_format($discountAmount, 2) . ' on fees)';
                                        }
                                        
                                        return $displayText;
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
                                
                                Infolists\Components\TextEntry::make('total_discount_amount')
                                    ->label('Total Discount Amount')
                                    ->getStateUsing(function ($record) {
                                        $totalDiscount = $record->getTotalDiscountAmount();
                                        if ($totalDiscount <= 0) {
                                            return '€0.00';
                                        }
                                        return '€' . number_format($totalDiscount, 2);
                                    })
                                    ->color('success'),
                                
                                Infolists\Components\TextEntry::make('total_savings')
                                    ->label('Total Savings on Fees')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        $totalSavings = 0;
                                        
                                        // Calculate buyer savings
                                        if ($record->buyer) {
                                            $originalBuyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate);
                                            $discountedBuyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate, $record->buyer);
                                            $totalSavings += ($originalBuyerCommission - $discountedBuyerCommission);
                                        }
                                        
                                        // Calculate seller savings
                                        if ($record->seller) {
                                            $originalSellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate);
                                            $discountedSellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate, $record->seller);
                                            $totalSavings += ($originalSellerCommission - $discountedSellerCommission);
                                        }
                                        
                                        if ($totalSavings <= 0) {
                                            return '€0.00';
                                        }
                                        
                                        return '€' . number_format($totalSavings, 2);
                                    })
                                    ->color('success')
                                    ->weight(FontWeight::Bold),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Commission Breakdown')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_commission_breakdown')
                                    ->label('Buyer Commission Breakdown')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product || !$record->buyer) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate original commission
                                        $originalCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate);
                                        
                                        // Calculate commission with discount
                                        $buyerCommission = \App\Services\CommissionService::calculateBuyerCommissionForDate($amount, $transactionDate, $record->buyer);
                                        
                                        $discountAmount = $originalCommission - $buyerCommission;
                                        $discountPercent = $originalCommission > 0 ? ($discountAmount / $originalCommission) * 100 : 0;
                                        
                                        $breakdown = "Original: €" . number_format($originalCommission, 2);
                                        $breakdown .= "\nFinal: €" . number_format($buyerCommission, 2);
                                        
                                        if ($discountAmount > 0) {
                                            $breakdown .= "\nDiscount: €" . number_format($discountAmount, 2);
                                            $breakdown .= "\nDiscount: " . number_format($discountPercent, 1) . "%";
                                        }
                                        
                                        return $breakdown;
                                    })
                                    ->color('info')
                                    ->columnSpanFull(),
                                
                                Infolists\Components\TextEntry::make('seller_commission_breakdown')
                                    ->label('Seller Commission Breakdown')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product || !$record->seller) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Calculate original commission
                                        $originalCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate);
                                        
                                        // Calculate commission with discount
                                        $sellerCommission = \App\Services\CommissionService::calculateSellerCommissionForDate($amount, $transactionDate, $record->seller);
                                        
                                        $discountAmount = $originalCommission - $sellerCommission;
                                        $discountPercent = $originalCommission > 0 ? ($discountAmount / $originalCommission) * 100 : 0;
                                        
                                        $breakdown = "Original: €" . number_format($originalCommission, 2);
                                        $breakdown .= "\nFinal: €" . number_format($sellerCommission, 2);
                                        
                                        if ($discountAmount > 0) {
                                            $breakdown .= "\nDiscount: €" . number_format($discountAmount, 2);
                                            $breakdown .= "\nDiscount: " . number_format($discountPercent, 1) . "%";
                                        }
                                        
                                        return $breakdown;
                                    })
                                    ->color('info')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Discount Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_discount_info')
                                    ->label('Buyer Discount Details')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product || !$record->buyer) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Get the best available discount for buyer
                                        $buyerDiscount = \App\Services\CommissionService::getBestAvailableDiscountForUser($record->buyer, $record);
                                        
                                        if ($buyerDiscount['type'] === 'none') {
                                            return 'No discount applied';
                                        }
                                        
                                        $discountText = $buyerDiscount['percentage'] . '% discount';
                                        
                                        if ($buyerDiscount['type'] === 'code' && $buyerDiscount['discount_code']) {
                                            $code = $buyerDiscount['discount_code'];
                                            $discountText .= ' via code: ' . $code['code'];
                                            
                                            if ($code['type'] === 'count_based' && $code['remaining_uses'] !== null) {
                                                $discountText .= ' (' . $code['remaining_uses'] . ' uses remaining)';
                                            }
                                        } elseif ($buyerDiscount['type'] === 'permanent') {
                                            $discountText .= ' (permanent user discount)';
                                        }
                                        
                                        return $discountText;
                                    })
                                    ->color('success'),
                                
                                Infolists\Components\TextEntry::make('seller_discount_info')
                                    ->label('Seller Discount Details')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->product || !$record->seller) return 'N/A';
                                        
                                        $amount = (float) $record->product->price;
                                        $transactionDate = $record->created_at;
                                        
                                        // Get the best available discount for seller
                                        $sellerDiscount = \App\Services\CommissionService::getBestAvailableDiscountForUser($record->seller, $record);
                                        
                                        if ($sellerDiscount['type'] === 'none') {
                                            return 'No discount applied';
                                        }
                                        
                                        $discountText = $sellerDiscount['percentage'] . '% discount';
                                        
                                        if ($sellerDiscount['type'] === 'code' && $sellerDiscount['discount_code']) {
                                            $code = $sellerDiscount['discount_code'];
                                            $discountText .= ' via code: ' . $code['code'];
                                            
                                            if ($code['type'] === 'count_based' && $code['remaining_uses'] !== null) {
                                                $discountText .= ' (' . $code['remaining_uses'] . ' uses remaining)';
                                            }
                                        } elseif ($sellerDiscount['type'] === 'permanent') {
                                            $discountText .= ' (permanent user discount)';
                                        }
                                        
                                        return $discountText;
                                    })
                                    ->color('success'),
                            ]),
                        
                        Infolists\Components\TextEntry::make('discount_code_usage')
                            ->label('Discount Code Usage')
                            ->getStateUsing(function ($record) {
                                try {
                                    $discountService = app(\App\Services\DiscountService::class);
                                    $usage = $discountService->getTransactionDiscountUsage($record->id);
                                    
                                    if (!$usage) {
                                        return 'No discount code was used for this transaction';
                                    }
                                    
                                    $code = $usage['discount_code'];
                                    $user = $usage['user'];
                                    
                                    $usageText = "Code '{$code['code']}' ({$code['name']}) used by {$user['name']}";
                                    $usageText .= "\nDiscount: €" . number_format($usage['discount_amount'], 2);
                                    $usageText .= "\nOriginal amount: €" . number_format($usage['original_amount'], 2);
                                    $usageText .= "\nFinal amount: €" . number_format($usage['final_amount'], 2);
                                    $usageText .= "\nUsed at: " . $usage['used_at']->format('M j, Y H:i');
                                    
                                    return $usageText;
                                } catch (\Exception $e) {
                                    return 'Error retrieving discount code usage information';
                                }
                            })
                            ->columnSpanFull()
                            ->color('info'),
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
            \App\Filament\Resources\TransactionResource\RelationManagers\DiscountCodeUsageRelationManager::class,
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