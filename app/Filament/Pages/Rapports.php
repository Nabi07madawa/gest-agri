<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class Rapports extends Page
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static UnitEnum|string|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Rapports';

    protected static ?string $title = 'Rapports Imprimables';

    protected string $view = 'filament.pages.rapports';

    protected static ?int $navigationSort = 99;
}
