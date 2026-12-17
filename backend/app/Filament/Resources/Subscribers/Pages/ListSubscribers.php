<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\Subscriber;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export active (CSV)')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn (): StreamedResponse => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['email', 'locale', 'source', 'confirmed_at']);
                    Subscriber::active()->orderBy('id')->each(fn ($s) => fputcsv($out, [
                        $s->email, $s->locale, $s->source, $s->confirmed_at?->toDateTimeString(),
                    ]));
                    fclose($out);
                }, 'grabsgames-subscribers-'.now()->format('Y-m-d').'.csv')),
        ];
    }
}
