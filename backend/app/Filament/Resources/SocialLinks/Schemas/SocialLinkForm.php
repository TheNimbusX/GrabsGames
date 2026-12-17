<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Models\SocialLink;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('platform')->options(SocialLink::PLATFORMS)->required(),
            TextInput::make('label')->required()->maxLength(80)->helperText('Shown on the site, e.g. @defenseofolympus'),
            TextInput::make('url')->url()->required()->columnSpanFull(),
            TextInput::make('sort')->numeric()->default(0),
            Toggle::make('is_visible')->label('Visible')->default(true),
        ]);
    }
}
