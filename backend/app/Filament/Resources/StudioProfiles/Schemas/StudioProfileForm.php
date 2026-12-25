<?php

namespace App\Filament\Resources\StudioProfiles\Schemas;

use App\Filament\Support\Translatable as T;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class StudioProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        $localized = fn (string $field, string $label) => Tabs::make($label)->tabs([
            Tab::make('EN')->schema([TextInput::make("{$field}.en")->label($label)]),
            Tab::make('RU')->schema([TextInput::make("{$field}.ru")->label($label)]),
            Tab::make('ES')->schema([TextInput::make("{$field}.es")->label($label)]),
        ]);

        return $schema->components([
            Section::make('Home page hero')->schema([
                T::tabs('Hero', [
                    T::textarea('hero_title', 'Hero title: line 1 white, line 2 gold', 2),
                    T::textarea('hero_text', 'Hero text', 3),
                ]),
            ]),
            Section::make('About the founder')->columns(2)->schema([
                TextInput::make('founder_name')->label('Name'),
                FileUpload::make('founder_photo')->label('Photo')->disk('public')->directory('studio')->image()->avatar(),
                T::tabs('Founder', [
                    T::text('founder_role', 'Role'),
                    T::textarea('founder_bio', 'Story (blank line = new paragraph)', 8),
                ]),
                Repeater::make('founder_facts')->label('Facts (big number + caption)')->schema([
                    $localized('value', 'Value'),
                    $localized('label', 'Caption'),
                ])->grid(2)->collapsible()->columnSpanFull(),
            ]),
            Section::make('Search engines')
                ->description('Google Search Console, Yandex Webmaster and Bing Webmaster ask to prove that the site is yours. Choose the "HTML tag" way there and paste the tag here.')
                ->columns(3)->collapsed()->schema([
                    TextInput::make('verify_google')->label('Google tag or code'),
                    TextInput::make('verify_yandex')->label('Yandex tag or code'),
                    TextInput::make('verify_bing')->label('Bing tag or code'),
                ]),
            Section::make('Ticker line')->schema([
                Repeater::make('ticker')->label('Items')->schema([
                    TextInput::make('en')->label('EN'),
                    TextInput::make('ru')->label('RU'),
                    TextInput::make('es')->label('ES'),
                ])->columns(3)->reorderable(),
            ]),
        ]);
    }
}
