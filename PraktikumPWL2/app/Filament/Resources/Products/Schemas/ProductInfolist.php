<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Tabs;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Product Details')
                    ->tabs([
                        // ===============================
                        // Tab 1: Product Info
                        // ===============================
                        Tabs\Tab::make('Product Info')
                            ->icon('heroicon-o-information-circle') // [TUGAS 4] Icon tiap tab
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight('bold')
                                    ->color('primary'),

                                TextEntry::make('id')
                                    ->label('Product ID'),

                                TextEntry::make('sku')
                                    ->label('Product SKU')
                                    ->badge()
                                    ->color('warning'),

                                TextEntry::make('description')
                                    ->label('Product Description'),

                                TextEntry::make('created_at')
                                    ->label('Product Creation Date')
                                    ->date('d M Y')
                                    ->color('info'),
                            ]),

                        // ===============================
                        // Tab 2: Pricing & Stock
                        // ===============================
                        Tabs\Tab::make('Pricing & Stock')
                            ->icon('heroicon-o-banknotes') // [TUGAS 4] Icon tiap tab
                            ->schema([
                                TextEntry::make('price')
                                    ->label('Product Price')
                                    ->icon('heroicon-o-currency-dollar')
                                    ->formatStateUsing(
                                        fn(string $state): string =>
                                        'Rp ' . number_format($state, 0, ',', '.')
                                    ),

                                TextEntry::make('stock')
                                    ->label('Product Stock')
                                    ->icon('heroicon-o-cube')
                                    ->badge() // [TUGAS 1] Badge stok dinamis
                                    ->formatStateUsing(function ($state) {
                                        if ($state <= 0) {
                                            return 'Habis';
                                        } elseif ($state <= 10) {
                                            return 'Sedikit (' . $state . ')';
                                        } else {
                                            return 'Tersedia (' . $state . ')';
                                        }
                                    })
                                    ->color(function ($state) { // [TUGAS 2] Warna badge berbeda
                                        if ($state <= 0) {
                                            return 'danger';
                                        } elseif ($state <= 10) {
                                            return 'warning';
                                        } else {
                                            return 'success';
                                        }
                                    }),
                            ]),

                        // ===============================
                        // Tab 3: Image and Status
                        // ===============================
                        Tabs\Tab::make('Image and Status')
                            ->icon('heroicon-o-photo') // [TUGAS 4] Icon tiap tab
                            ->schema([
                                ImageEntry::make('image')
                                    ->label('Product Image')
                                    ->disk('public'),

                                IconEntry::make('is_active')
                                    ->label('Is Active')
                                    ->boolean(),

                                IconEntry::make('is_featured')
                                    ->label('Is Featured')
                                    ->boolean(),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->vertical(), // [TUGAS 3] Tabs vertical
            ]);
    }
}
