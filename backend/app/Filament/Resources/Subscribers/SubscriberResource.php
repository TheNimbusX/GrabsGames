<?php

namespace App\Filament\Resources\Subscribers;

use App\Filament\Resources\Subscribers\Pages\ListSubscribers;
use App\Models\Subscriber;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SubscriberResource extends Resource
{
    protected static ?string $model = Subscriber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 5;

    public static function getNavigationBadge(): ?string
    {
        return (string) Subscriber::active()->count();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('locale')->badge(),
                TextColumn::make('source')->placeholder('site'),
                TextColumn::make('status')->badge()->getStateUsing(fn (Subscriber $r) => match (true) {
                    $r->unsubscribed_at !== null => 'unsubscribed',
                    $r->confirmed_at !== null => 'active',
                    default => 'pending',
                })->color(fn (string $state) => match ($state) {
                    'active' => 'success',
                    'pending' => 'warning',
                    default => 'gray',
                }),
                TextColumn::make('created_at')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                Filter::make('active')->label('Confirmed only')->query(fn (Builder $query) => $query->whereNotNull('confirmed_at')->whereNull('unsubscribed_at'))->default(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubscribers::route('/'),
        ];
    }
}
