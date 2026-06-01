<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // LEFT (2/3)
                Group::make([
                    Section::make("Fields")
                        ->description("Fill in the details of the post")
                        ->icon('heroicon-o-document-text')
                        ->schema([

                            Group::make([

                                TextInput::make('title')
                                    ->required()
                                    ->minLength(5)
                                    ->maxLength(100)
                                    ->validationMessages([
                                        'required' => 'Title wajib diisi.',
                                        'min' => 'Title minimal 5 karakter.',
                                    ]),

                                TextInput::make('slug')
                                    ->required()
                                    ->minLength(3)
                                    ->unique()
                                    ->validationMessages([
                                        'required' => 'Slug wajib diisi.',
                                        'min' => 'Slug minimal 3 karakter.',
                                        'unique' => 'Slug harus unik dan tidak boleh sama.',
                                    ]),

                                Select::make('category_id')
                                    ->required()
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->validationMessages([
                                        'required' => 'Category wajib dipilih.',
                                    ]),

                                ColorPicker::make('color'),

                            ])->columns(2),

                            MarkdownEditor::make("content")
                                ->columnSpanFull(),

                        ]),
                ])->columnSpan(2),

                // RIGHT (1/3)
                Group::make([

                    Section::make('Image Upload')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            FileUpload::make('image')
                                ->required()
                                ->image()
                                ->disk('public')
                                ->directory('post')
                                ->validationMessages([
                                    'required' => 'Image wajib diupload.',
                                ]),
                        ]),

                    Section::make('Meta Information')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema([
                            Select::make('tags')
                                ->relationship('tags', 'name')
                                ->multiple()
                                ->preload(),
                            Checkbox::make('published'),
                            DateTimePicker::make('published_at')
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                ])->columnSpan(1)->columns(1),

            ])
            ->columns(3);
    }
}
