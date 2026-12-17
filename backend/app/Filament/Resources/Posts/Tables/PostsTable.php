<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Jobs\SendPostToSubscribers;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable()->limit(60),
                TextColumn::make('game.title')->label('Game'),
                TextColumn::make('published_at')->label('Published')->dateTime('d.m.Y H:i')->placeholder('Draft')->sortable(),
                TextColumn::make('notified_at')->label('Emailed')->since()->placeholder('No'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('notify')
                    ->label('Email subscribers')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->modalDescription(fn () => 'Send this post to '.Subscriber::active()->count().' confirmed subscribers, each in their own language.')
                    ->visible(fn (Post $record) => $record->isPublished() && $record->notified_at === null)
                    ->action(function (Post $record) {
                        SendPostToSubscribers::dispatch($record);
                        Notification::make()->title('Sending started')->success()->send();
                    }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
