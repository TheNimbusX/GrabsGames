<?php

namespace App\Filament\Resources\Visits\Pages;

use App\Filament\Resources\Visits\VisitResource;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListVisits extends ListRecords
{
    protected static string $resource = VisitResource::class;

    protected Width|string|null $maxContentWidth = Width::Full;

    protected ?string $subheading = 'Everyone who opened the site, newest first. Click a row to see the pages. Times are for Barcelona. Bots from data centres are hidden: turn off "Without bots" in the filters to see them.';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('ignore')
                ->label('Do not count another device')
                ->icon('heroicon-o-eye-slash')
                ->color('gray')
                ->modalHeading('Leave a device out of the statistics')
                ->modalDescription('Browsers signed in to this panel, and everything on the same Wi-Fi, are already left out. For another phone or a teammate, open this link there once.')
                ->schema([
                    TextInput::make('link')->label('Link')->default(url('/api/ignore-me'))->readOnly()->copyable(),
                ])
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Close'),
        ];
    }
}
