<?php

namespace App\Filament\Resources\Visits;

use App\Filament\Resources\Visits\Pages\ListVisits;
use App\Models\Visit;
use App\Support\Traffic;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** The journal: who came, when, from where, and what they looked at. */
class VisitResource extends Resource
{
    protected static ?string $model = Visit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?int $navigationSort = 0;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Traffic::visits(1)->count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Visits today';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('started_at', 'desc')
            ->poll('30s')
            ->paginationPageOptions([25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->columns([
                TextColumn::make('started_at')->label('When')->dateTime('d.m.Y H:i', Traffic::TIMEZONE)->sortable()
                    ->description(fn (Visit $r) => $r->started_at->diffForHumans()),
                TextColumn::make('city')->label('Where')
                    ->state(fn (Visit $r) => $r->city ?? $r->region ?? $r->countryName())->placeholder('Unknown')
                    ->description(fn (Visit $r) => $r->city
                        ? implode(', ', array_unique(array_filter([$r->region !== $r->city ? $r->region : null, $r->countryName()])))
                        : null)
                    ->tooltip(fn (Visit $r) => $r->hosting ? "Through a data centre: $r->hosting" : null)
                    ->icon(fn (Visit $r) => $r->hosting ? Heroicon::OutlinedServerStack : null)
                    ->searchable(['city', 'region']),
                TextColumn::make('from')->label('Came from')->state(fn (Visit $r) => $r->from())->placeholder('Direct')->badge()->color('gray'),
                TextColumn::make('browser')->label('Device')
                    ->state(fn (Visit $r) => implode(' · ', array_filter([$r->os, $r->browser])))->placeholder('Unknown')
                    ->description(fn (Visit $r) => implode(', ', array_filter([$r->device, $r->locale]))),
                TextColumn::make('entry_path')->label('First page')->limit(26)->tooltip(fn (Visit $r) => $r->entry_path)->searchable(),
                TextColumn::make('views')->label('Pages')->numeric()->sortable(),
                TextColumn::make('seconds')->label('Time')->formatStateUsing(fn (int $state) => $state ? Traffic::duration($state) : '-')->sortable(),
                TextColumn::make('clicks')->label('Followed')->state(fn (Visit $r) => array_values(array_unique($r->clicks ?? [])))->badge()->color('success')->listWithLineBreaks()->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('country')->multiple()->options(fn () => Visit::guests()->whereNotNull('country')->distinct()->pluck('country')
                    ->mapWithKeys(fn (string $c) => [$c => Visit::nameOfCountry($c)])->sort()->all()),
                SelectFilter::make('from')->label('Came from')->options(fn () => Visit::guests()->toBase()
                    ->selectRaw('DISTINCT COALESCE(source, referrer_host) as host')->pluck('host')->filter()->sort()->mapWithKeys(fn (string $h) => [$h => $h])->all())
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'] ?? null, fn (Builder $query, string $h) => $query->whereRaw('COALESCE(source, referrer_host) = ?', [$h]))),
                SelectFilter::make('device')->options(['desktop' => 'Desktop', 'mobile' => 'Mobile', 'tablet' => 'Tablet']),
                Filter::make('dates')->columns(2)->schema([
                    DatePicker::make('since')->label('From'),
                    DatePicker::make('until')->label('To'),
                ])->query(fn (Builder $query, array $data) => $query
                    ->when($data['since'] ?? null, fn (Builder $query, string $d) => $query->whereDate('day', '>=', $d))
                    ->when($data['until'] ?? null, fn (Builder $query, string $d) => $query->whereDate('day', '<=', $d))),
                Filter::make('engaged')->label('Stayed: 2 pages or 10 seconds')->query(fn (Builder $query) => $query->where(fn (Builder $query) => $query->where('views', '>', 1)->orWhere('seconds', '>=', 10))),
                Filter::make('guests')->label('Without us')->query(fn (Builder $query) => $query->where('is_own', false))->default(),
                Filter::make('people')->label('Without bots')->query(fn (Builder $query) => $query->people())->default(),
            ])
            ->recordActions([ViewAction::make()->modalHeading(fn (Visit $r) => $r->place() ?? 'Visit')])
            ->recordAction('view');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->columnSpanFull()->schema([
                TextEntry::make('started_at')->label('Came')->dateTime('d.m.Y H:i:s', Traffic::TIMEZONE),
                TextEntry::make('last_seen_at')->label('Last seen')->dateTime('H:i:s', Traffic::TIMEZONE),
                TextEntry::make('seconds')->label('Time on site')->formatStateUsing(fn (int $state) => Traffic::duration($state)),
                TextEntry::make('from')->label('Came from')->state(fn (Visit $r) => $r->from())->placeholder('Direct'),
                TextEntry::make('browser')->label('Device')->state(fn (Visit $r) => implode(' · ', array_filter([$r->device, $r->os, $r->browser])))->placeholder('Unknown'),
                TextEntry::make('clicks')->label('Followed links to')->badge()->placeholder('None'),
                TextEntry::make('hosting')->label('Through a data centre (VPN or bot)')->columnSpanFull()->visible(fn (Visit $r) => (bool) $r->hosting),
            ]),
            ViewEntry::make('pages')->view('filament.visit-pages')->columnSpanFull(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListVisits::route('/')];
    }
}
