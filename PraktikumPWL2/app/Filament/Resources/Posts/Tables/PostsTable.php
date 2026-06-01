<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Checkbox;
use Filament\Tables\Filters\SelectFilter;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Aktifkan sorting pada semua kolom teks [cite: 391]
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('title')
                    ->sortable() // Line 21
                    ->toggleable()
                    ->searchable(),

                TextColumn::make('slug')
                    ->sortable() // Line 23
                    ->toggleable()
                    ->searchable(),

                TextColumn::make('category.name')
                    ->sortable() // Line 25
                    ->toggleable()
                    ->searchable(),
                ColorColumn::make('color')
                    ->toggleable(isToggledHiddenByDefault:  true),

                ImageColumn::make('image')
                    ->disk('public')
                    ->checkFileExistence(false),

                TextColumn::make('tags')
                    ->label('Tags')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault:  true),


                IconColumn::make('published')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created At') // [cite: 209]
                    ->dateTime() // [cite: 210]
                    ->sortable(), // Line 39

            ])
            // 2. Buat default sorting berdasarkan Created At descending [cite: 392, 374]
            ->defaultSort('created_at', 'desc') // Line 42
            ->filters([
                //
                SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Category')
                    ->preload(),
                Filter::make('created_at')
                    ->label('Creation Date')
                    ->schema([
                        DatePicker::make('created_at')
                            ->label('Select Date'),
                    ])
            ])
            ->recordActions([
                ReplicateAction::make(),
                EditAction::make(),
                DeleteAction::make(),
               Action::make('status')
                    ->label('status change')
                    ->icon('heroicon-o-check-circle')
                    ->schema([
                        Checkbox::make('published')
                            ->default(fn ($record) : bool => $record->published),
                    ])
                    ->action(function ($record, $data) {
                        $record->update(['published' => $data['published']]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
