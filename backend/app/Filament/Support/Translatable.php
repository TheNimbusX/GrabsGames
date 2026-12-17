<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/** Builds EN / RU / ES tabs for a JSON column shaped like {"en": "...", "ru": "...", "es": "..."}. */
class Translatable
{
    private const LABELS = ['en' => 'EN', 'ru' => 'RU', 'es' => 'ES'];

    public static function tabs(string $label, array $fields): Tabs
    {
        $tabs = [];
        foreach (self::LABELS as $locale => $name) {
            $tabs[] = Tab::make($name)->schema(array_map(fn (Closure $make) => $make($locale), $fields));
        }

        return Tabs::make($label)->tabs($tabs)->columnSpanFull();
    }

    public static function text(string $column, string $label, bool $requiredEn = false, int $max = 255): Closure
    {
        return fn (string $locale): Field => TextInput::make("{$column}.{$locale}")
            ->label($label)
            ->maxLength($max)
            ->required($requiredEn && $locale === 'en');
    }

    public static function textarea(string $column, string $label, int $rows = 3): Closure
    {
        return fn (string $locale): Field => Textarea::make("{$column}.{$locale}")->label($label)->rows($rows);
    }

    public static function rich(string $column, string $label): Closure
    {
        return fn (string $locale): Field => RichEditor::make("{$column}.{$locale}")
            ->label($label)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('posts/inline');
    }
}
