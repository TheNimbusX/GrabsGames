<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\Translatable as T;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Post')->columns(3)->schema([
                TextInput::make('slug')->required()->alphaDash()->unique(ignoreRecord: true)
                    ->helperText('Part of the link: /news/your-slug'),
                Select::make('game_id')->relationship('game', 'title')->label('Game (optional)'),
                DateTimePicker::make('published_at')->label('Publish at')->seconds(false)
                    ->helperText('Empty = draft. A future date publishes it later.'),
                FileUpload::make('cover')->disk('public')->directory('posts')->image()->maxSize(12288)->columnSpanFull(),
            ]),
            Section::make('Content')->schema([
                T::tabs('Content', [
                    fn (string $locale) => TextInput::make("title.{$locale}")->label('Title')->maxLength(160)
                        ->required($locale === 'en')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, $set, $get) use ($locale) {
                            if ($locale === 'en' && blank($get('slug'))) {
                                $set('slug', Str::slug((string) $state));
                            }
                        }),
                    T::textarea('excerpt', 'Excerpt (cards and emails)', 3),
                    T::rich('body', 'Body'),
                ]),
            ]),
        ]);
    }
}
