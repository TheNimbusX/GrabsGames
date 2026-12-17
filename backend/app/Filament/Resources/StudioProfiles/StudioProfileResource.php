<?php

namespace App\Filament\Resources\StudioProfiles;

use App\Filament\Resources\StudioProfiles\Pages\EditStudioProfile;
use App\Filament\Resources\StudioProfiles\Schemas\StudioProfileForm;
use App\Models\StudioProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class StudioProfileResource extends Resource
{
    protected static ?string $model = StudioProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $navigationLabel = 'Studio & founder';

    protected static ?string $modelLabel = 'studio profile';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return StudioProfileForm::configure($schema);
    }

    public static function getNavigationUrl(): string
    {
        return static::getUrl('edit', ['record' => StudioProfile::current()]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => EditStudioProfile::route('/'),
            'edit' => EditStudioProfile::route('/{record}/edit'),
        ];
    }
}
