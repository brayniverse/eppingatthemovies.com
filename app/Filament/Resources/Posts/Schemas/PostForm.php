<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                         ->required()
                         ->live(onBlur: true)
                         ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                             if (($get('slug') ?? '') !== Str::slug($old)) {
                                 return;
                             }

                             $set('slug', Str::slug($state));
                         }),
                TextInput::make('slug')
                         ->required()
                         ->maxLength(255)
                         ->unique(Post::class, 'slug', fn ($record) => $record)
                         ->disabled(fn (?string $operation, ?Post $record) => $operation == 'edit'),
                MarkdownEditor::make('content')
                              ->required()
                              ->columnSpanFull(),
                FileUpload::make('image')->image()->nullable(),
                TextInput::make('description')->required(),
            ]);
    }
}
