<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Filament\Support\Translatable as T;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        $media = fn (string $name, string $label, string $dir = 'games') => FileUpload::make($name)
            ->label($label)->disk('public')->directory($dir)->image()->maxSize(12288);

        $localized = fn (string $field, string $label, bool $area = false) => Tabs::make($label)->tabs([
            Tab::make('EN')->schema([($area ? Textarea::make("{$field}.en") : TextInput::make("{$field}.en"))->label($label)]),
            Tab::make('RU')->schema([($area ? Textarea::make("{$field}.ru") : TextInput::make("{$field}.ru"))->label($label)]),
            Tab::make('ES')->schema([($area ? Textarea::make("{$field}.es") : TextInput::make("{$field}.es"))->label($label)]),
        ]);

        return $schema->components([
            Section::make('Main')->columns(3)->schema([
                TextInput::make('title')->required()->maxLength(120),
                TextInput::make('slug')->required()->alphaDash()->unique(ignoreRecord: true),
                Select::make('theme')->options(['night' => 'Night (OWHAP)', 'games' => 'Games (Olympus Games)'])->required(),
                TextInput::make('sort')->numeric()->default(0),
                Toggle::make('is_published')->label('Published')->default(true),
                TextInput::make('platforms')->placeholder('Windows (Steam)'),
                TextInput::make('publisher')->placeholder('Forklift Interactive'),
            ]),
            Section::make('Publisher')->columns(2)->collapsed()->schema([
                TextInput::make('publisher_url')->label('Publisher website')->url(),
                FileUpload::make('publisher_logo')->label('Publisher logo (dark logo, shown on a light plate)')
                    ->disk('public')->directory('publishers')->image(),
            ]),
            Section::make('Texts')->schema([
                T::tabs('Texts', [
                    T::text('tagline', 'Tagline', true),
                    T::text('genre', 'Genre'),
                    T::text('release_label', 'Release label (e.g. February 2027)'),
                    T::textarea('summary', 'Short summary (cards)', 3),
                    T::textarea('description', 'Long description (game page)', 6),
                    T::text('highlights_title', 'Highlights block title'),
                ]),
            ]),
            Section::make('Links')->columns(3)->schema([
                TextInput::make('steam_url')->url(),
                TextInput::make('itch_url')->url(),
                TextInput::make('discord_url')->url(),
            ]),
            Section::make('Media')->columns(2)->schema([
                $media('logo', 'Logo (transparent PNG)'),
                $media('cover', 'Card cover'),
                $media('hero_image', 'Hero image (wide)'),
                FileUpload::make('hero_video')->label('Hero video loop (mp4)')->disk('public')->directory('games/video')
                    ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(30720),
                FileUpload::make('trailer')->label('Trailer (mp4, plays with sound on click)')->disk('public')->directory('games/trailer')
                    ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(122880),
                FileUpload::make('trailer_poster')->label('Trailer poster')->disk('public')->directory('games/trailer')->image(),
                FileUpload::make('screenshots')->label('Screenshots')->disk('public')->directory('games/shots')
                    ->image()->multiple()->reorderable()->maxSize(12288)->columnSpanFull(),
                FileUpload::make('presskit')->label('Press kit (zip)')->disk('public')->directory('games/presskit')
                    ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed'])->maxSize(204800),
            ]),
            Section::make('Animated scenes (reel on the game page, the first one is also on the home card)')->collapsed()->schema([
                Repeater::make('scenes')->schema([
                    FileUpload::make('src')->label('Video (mp4 loop, 1080p, no sound)')->disk('public')->directory('games/scenes')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(30720)->required(),
                    FileUpload::make('src_small')->label('Light copy for phones (optional)')->disk('public')->directory('games/scenes')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(30720),
                    FileUpload::make('poster')->label('First frame')->disk('public')->directory('games/scenes')->image()->required(),
                    $localized('caption', 'Caption'),
                ])->reorderable()->collapsible()->collapsed()->columns(1),
            ]),
            Section::make('Video loops')->collapsed()->schema([
                Repeater::make('loops')->schema([
                    FileUpload::make('src')->label('Video (mp4)')->disk('public')->directory('games/video')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(30720)->required(),
                    FileUpload::make('poster')->label('Poster')->disk('public')->directory('games/video')->image(),
                    $localized('caption', 'Caption'),
                ])->reorderable()->collapsible()->columns(1),
            ]),
            Section::make('Features')->collapsed()->schema([
                Repeater::make('features')->schema([
                    $localized('title', 'Title'),
                    $localized('text', 'Text', true),
                    FileUpload::make('media')->label('Image or video loop (mp4)')->disk('public')->directory('games/features')
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'video/mp4', 'video/webm'])->maxSize(30720),
                ])->reorderable()->collapsible(),
            ]),
            Section::make('Highlights (gods, disciplines)')->collapsed()->schema([
                Repeater::make('highlights')->schema([
                    $localized('name', 'Name'),
                    $localized('note', 'Note'),
                    FileUpload::make('image')->disk('public')->directory('games/highlights')->image(),
                    Toggle::make('secret')->label('Classified: show a "secret" stamp (use an already blurred picture)'),
                ])->reorderable()->collapsible()->grid(2),
            ]),
            Section::make('Search engines')->collapsed()
                ->description('What Google and Yandex show in results. {release} turns into the release label.')->schema([
                    T::tabs('Search', [
                        T::text('seo_title', 'Title (up to about 60 characters)'),
                        T::textarea('seo_description', 'Description (up to about 160 characters)', 3),
                    ]),
                ]),
            Section::make('Questions and answers')->collapsed()->schema([
                Repeater::make('faq')->hiddenLabel()->schema([
                    $localized('question', 'Question'),
                    $localized('answer', 'Answer', true),
                ])->reorderable()->collapsible(),
            ]),
            Section::make('Fact sheet')->collapsed()->schema([
                Repeater::make('facts')->schema([
                    $localized('label', 'Label'),
                    $localized('value', 'Value'),
                ])->reorderable()->collapsible()->grid(2),
            ]),
        ]);
    }
}
