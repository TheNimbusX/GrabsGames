<?php

namespace App\Filament\Pages;

use App\Support\Traffic;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('period')->label('Period')->options(Traffic::PERIODS)->default('30')->selectablePlaceholder(false),
        ]);
    }
}
