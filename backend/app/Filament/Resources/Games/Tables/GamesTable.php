<?php

namespace App\Filament\Resources\Games\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GamesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('logo')->disk('public')->height(32),
                TextColumn::make('title')->searchable(),
                TextColumn::make('release_label.en')->label('Release'),
                IconColumn::make('is_published')->boolean()->label('Published'),
                TextColumn::make('updated_at')->since()->label('Updated'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
