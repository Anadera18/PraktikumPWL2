<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Checkbox;
use Filament\Actions\Action;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // Step 1 with Icon
                    Step::make('Product Info')
                        ->icon('heroicon-o-information-circle') // Task 1: Add Icon [cite: 945]
                        ->description('Isi Informasi Produk')
                        ->schema([
                            Group::make([
                                TextInput::make('name')->required(),
                                TextInput::make('sku')->required(),
                            ])->columns(2),
                            MarkdownEditor::make('description')->columnSpanFull(),
                        ]),

                    // Step 2 with Icon and Min Price Validation
                    Step::make('Product Price and Stock')
                        ->icon('heroicon-o-currency-dollar') // Task 1: Add Icon [cite: 945]
                        ->description('Isi Harga Produk')
                        ->schema([
                            Group::make([
                                TextInput::make('price')
                                    ->numeric()
                                    ->minValue(1) // Task 2: Validation price > 0 [cite: 946]
                                    ->required(),
                                TextInput::make('stock')
                                    ->numeric()
                                    ->required(),
                            ])->columns(2),
                        ]),

                    // Step 3 with Icon
                    Step::make('Media and status')
                        ->icon('heroicon-o-photo') // Task 1: Add Icon [cite: 945]
                        ->description('Isi Gambar Produk')
                        ->schema([
                            FileUpload::make('image')
                                ->disk('public')
                                ->directory('products')
                                ->columnSpanFull(),
                            Checkbox::make('is_active'),
                            Checkbox::make('is_featured'),
                        ]),
                ])
                    ->columnSpanFull()
                    ->submitAction(
                        Action::make('save')
                            ->label('Save Product')
                            ->submit('save')
                            ->color('primary')
                    ),
            ]);
    }
}
