<?php

namespace App\Filament\Resources\StudioProfiles\Pages;

use App\Filament\Resources\StudioProfiles\StudioProfileResource;
use App\Models\StudioProfile;
use Filament\Resources\Pages\EditRecord;

class EditStudioProfile extends EditRecord
{
    protected static string $resource = StudioProfileResource::class;

    public function mount(int|string|null $record = null): void
    {
        parent::mount($record ?? StudioProfile::current()->getKey());
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
